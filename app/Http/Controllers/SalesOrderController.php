<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Item;
use App\Models\SalesOrder;
use App\Models\SalesOrderLine;
use App\Models\StockTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SalesOrderController extends Controller
{
    public function index(Request $request): View
    {
        $customerId = $request->integer('customer_id');
        $status = $request->string('status')->toString();
        $scope = $request->string('scope')->toString();
        $from = $request->date('from');
        $to = $request->date('to');

        $orders = SalesOrder::with('customer')
            ->when($customerId, fn ($q) => $q->where('customer_id', $customerId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->when($request->user()?->isSuperadmin() && $scope === 'deleted', fn ($query) => $query->onlyTrashed())
            ->when($request->user()?->isSuperadmin() && $scope === 'all', fn ($query) => $query->withTrashed())
            ->orderByDesc('date')
            ->paginate(10)
            ->withQueryString();

        $customers = Contact::where('type', 'customer')->orderBy('name')->get();

        return view('sales-orders.index', compact('orders', 'customers', 'customerId', 'status', 'from', 'to', 'scope'));
    }

    public function create(): View
    {
        $customers = Contact::where('type', 'customer')->orderBy('name')->get();
        $items = Item::orderBy('name')->get();
        return view('sales-orders.create', compact('customers', 'items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateOrder($request);

        DB::transaction(function () use ($data) {
            $order = SalesOrder::create([
                'order_no' => $data['order_no'] ?? ('SO-' . now()->format('YmdHis')),
                'date' => $data['date'],
                'customer_id' => $data['customer_id'],
                'status' => 'draft',
                'total' => 0,
            ]);

            $total = $this->syncLines($order, $data['lines']);
            $order->update(['total' => $total]);
        });

        $this->logAction('create', 'sales_order', null, ['customer_id' => $data['customer_id']]);

        return redirect()->route('sales-orders.index')->with('success', 'Sales order created');
    }

    public function show(SalesOrder $salesOrder): View
    {
        $salesOrder->load('customer', 'lines.item');
        return view('sales-orders.show', compact('salesOrder'));
    }

    public function edit(SalesOrder $salesOrder): View
    {
        if ($salesOrder->status !== 'draft') {
            abort(422, 'Cannot edit a confirmed order');
        }
        $customers = Contact::where('type', 'customer')->orderBy('name')->get();
        $items = Item::orderBy('name')->get();
        $salesOrder->load('lines');
        return view('sales-orders.edit', compact('salesOrder', 'customers', 'items'));
    }

    public function update(Request $request, SalesOrder $salesOrder): RedirectResponse
    {
        if ($salesOrder->status !== 'draft') {
            abort(422, 'Cannot edit a confirmed order');
        }

        $data = $this->validateOrder($request, $salesOrder->id);

        DB::transaction(function () use ($data, $salesOrder) {
            $salesOrder->update([
                'date' => $data['date'],
                'customer_id' => $data['customer_id'],
            ]);
            $total = $this->syncLines($salesOrder, $data['lines'], replace: true);
            $salesOrder->update(['total' => $total]);
        });

        $this->logAction('update', 'sales_order', $salesOrder->id, ['status' => $salesOrder->status]);

        return redirect()->route('sales-orders.index')->with('success', 'Sales order updated');
    }

    public function destroy(SalesOrder $salesOrder): RedirectResponse
    {
        if ($salesOrder->status !== 'draft') {
            abort(422, 'Cannot delete a confirmed order');
        }
        Gate::authorize('admin-or-superadmin');
        $salesOrder->delete();
        $this->logAction('delete', 'sales_order', $salesOrder->id, ['status' => $salesOrder->status]);
        return redirect()->route('sales-orders.index')->with('success', 'Sales order deleted');
    }

    public function confirm(SalesOrder $salesOrder): RedirectResponse
    {
        if ($salesOrder->status !== 'draft') {
            return redirect()->route('sales-orders.index')->with('info', 'Only draft orders can be confirmed');
        }

        DB::transaction(function () use ($salesOrder) {
            $salesOrder->load('lines.item');

            if ($salesOrder->lines->isEmpty()) {
                abort(422, 'Cannot confirm an order without lines');
            }

            foreach ($salesOrder->lines as $line) {
                $item = $line->item()->lockForUpdate()->first();
                $newQty = $item->stock_quantity - $line->qty;
                if ($newQty < 0) {
                    abort(422, "Insufficient stock for {$item->name}");
                }

                $item->update(['stock_quantity' => $newQty]);

                StockTransaction::create([
                    'item_id' => $item->id,
                    'type' => 'stock_out',
                    'date' => $salesOrder->date,
                    'qty' => $line->qty,
                    'note' => 'SO ' . $salesOrder->order_no,
                ]);
            }

            $salesOrder->update(['status' => 'confirmed']);
        });

        $this->logAction('confirm', 'sales_order', $salesOrder->id, ['status' => 'confirmed']);

        return redirect()->route('sales-orders.index')->with('success', 'Order confirmed and stock decreased');
    }

    private function validateOrder(Request $request, int $orderId = null): array
    {
        $validated = $request->validate([
            'order_no' => ['nullable', 'string', 'max:50'],
            'date' => ['required', 'date'],
            'customer_id' => ['required', 'exists:contacts,id'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'exists:items,id'],
            'qty' => ['required', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:1'],
            'price' => ['required', 'array'],
            'price.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $lines = [];
        foreach ($validated['items'] as $index => $itemId) {
            $itemId = (int) $itemId;
            $qty = (int) ($validated['qty'][$index] ?? 0);
            $price = (float) ($validated['price'][$index] ?? 0);
            if ($itemId && $qty > 0) {
                $lines[] = [
                    'item_id' => $itemId,
                    'qty' => $qty,
                    'price' => $price,
                    'line_total' => $qty * $price,
                ];
            }
        }

        if (empty($lines)) {
            abort(422, 'At least one line is required');
        }

        return [
            'order_no' => $validated['order_no'] ?? null,
            'date' => $validated['date'],
            'customer_id' => $validated['customer_id'],
            'lines' => $lines,
        ];
    }

    public function restore(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $order = SalesOrder::withTrashed()->findOrFail($id);
        $order->restore();
        $this->logAction('restore', 'sales_order', $order->id);

        return redirect()->route('sales-orders.index', ['scope' => 'all'])->with('success', 'Sales order restored');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $order = SalesOrder::withTrashed()->findOrFail($id);
        $order->forceDelete();
        $this->logAction('force-delete', 'sales_order', $id);

        return redirect()->route('sales-orders.index')->with('success', 'Sales order permanently deleted');
    }

    private function syncLines(SalesOrder $order, array $lines, bool $replace = false): float
    {
        if ($replace) {
            $order->lines()->delete();
        }

        $total = 0;
        foreach ($lines as $line) {
            $total += $line['line_total'];
            $order->lines()->create($line);
        }

        return $total;
    }
}
