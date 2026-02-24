<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\StockTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    public function index(Request $request): View
    {
        $supplierId = $request->integer('supplier_id');
        $status = $request->string('status')->toString();
        $scope = $request->string('scope')->toString();
        $from = $request->date('from');
        $to = $request->date('to');

        $orders = PurchaseOrder::with('supplier')
            ->when($supplierId, fn ($q) => $q->where('supplier_id', $supplierId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->when($request->user()?->isSuperadmin() && $scope === 'deleted', fn ($query) => $query->onlyTrashed())
            ->when($request->user()?->isSuperadmin() && $scope === 'all', fn ($query) => $query->withTrashed())
            ->orderByDesc('date')
            ->paginate(10)
            ->withQueryString();

        $suppliers = Contact::where('type', 'supplier')->orderBy('name')->get();

        return view('purchase-orders.index', compact('orders', 'suppliers', 'supplierId', 'status', 'from', 'to', 'scope'));
    }

    public function create(): View
    {
        $suppliers = Contact::where('type', 'supplier')->orderBy('name')->get();
        $items = Item::orderBy('name')->get();
        return view('purchase-orders.create', compact('suppliers', 'items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateOrder($request);

        DB::transaction(function () use ($data) {
            $order = PurchaseOrder::create([
                'po_no' => $data['po_no'] ?? ('PO-' . now()->format('YmdHis')),
                'date' => $data['date'],
                'supplier_id' => $data['supplier_id'],
                'status' => 'draft',
                'total' => 0,
            ]);

            $total = $this->syncLines($order, $data['lines']);
            $order->update(['total' => $total]);
        });

        $this->logAction('create', 'purchase_order', null, ['supplier_id' => $data['supplier_id']]);

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order created');
    }

    public function show(PurchaseOrder $purchaseOrder): View
    {
        $purchaseOrder->load('supplier', 'lines.item');
        return view('purchase-orders.show', compact('purchaseOrder'));
    }

    public function edit(PurchaseOrder $purchaseOrder): View
    {
        if ($purchaseOrder->status !== 'draft') {
            abort(422, 'Cannot edit a received order');
        }
        $suppliers = Contact::where('type', 'supplier')->orderBy('name')->get();
        $items = Item::orderBy('name')->get();
        $purchaseOrder->load('lines');
        return view('purchase-orders.edit', compact('purchaseOrder', 'suppliers', 'items'));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        if ($purchaseOrder->status !== 'draft') {
            abort(422, 'Cannot edit a received order');
        }

        $data = $this->validateOrder($request, $purchaseOrder->id);

        DB::transaction(function () use ($data, $purchaseOrder) {
            $purchaseOrder->update([
                'date' => $data['date'],
                'supplier_id' => $data['supplier_id'],
            ]);
            $total = $this->syncLines($purchaseOrder, $data['lines'], replace: true);
            $purchaseOrder->update(['total' => $total]);
        });

        $this->logAction('update', 'purchase_order', $purchaseOrder->id, ['status' => $purchaseOrder->status]);

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order updated');
    }

    public function destroy(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        if ($purchaseOrder->status !== 'draft') {
            abort(422, 'Cannot delete a received order');
        }
        Gate::authorize('admin-or-superadmin');
        $purchaseOrder->delete();
        $this->logAction('delete', 'purchase_order', $purchaseOrder->id, ['status' => $purchaseOrder->status]);
        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order deleted');
    }

    public function receive(PurchaseOrder $purchaseOrder): RedirectResponse
    {
        if ($purchaseOrder->status !== 'draft') {
            return redirect()->route('purchase-orders.index')->with('info', 'Only draft orders can be received');
        }

        DB::transaction(function () use ($purchaseOrder) {
            $purchaseOrder->load('lines.item');

            if ($purchaseOrder->lines->isEmpty()) {
                abort(422, 'Cannot receive an order without lines');
            }

            foreach ($purchaseOrder->lines as $line) {
                $item = $line->item()->lockForUpdate()->first();
                $item->update(['stock_quantity' => $item->stock_quantity + $line->qty]);

                StockTransaction::create([
                    'item_id' => $item->id,
                    'type' => 'stock_in',
                    'date' => $purchaseOrder->date,
                    'qty' => $line->qty,
                    'note' => 'PO ' . $purchaseOrder->po_no,
                ]);
            }

            $purchaseOrder->update(['status' => 'received']);
        });

        $this->logAction('receive', 'purchase_order', $purchaseOrder->id, ['status' => 'received']);

        return redirect()->route('purchase-orders.index')->with('success', 'Order received and stock increased');
    }

    private function validateOrder(Request $request, int $orderId = null): array
    {
        $validated = $request->validate([
            'po_no' => ['nullable', 'string', 'max:50'],
            'date' => ['required', 'date'],
            'supplier_id' => ['required', 'exists:contacts,id'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'exists:items,id'],
            'qty' => ['required', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:1'],
            'cost' => ['required', 'array'],
            'cost.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $lines = [];
        foreach ($validated['items'] as $index => $itemId) {
            $itemId = (int) $itemId;
            $qty = (int) ($validated['qty'][$index] ?? 0);
            $cost = (float) ($validated['cost'][$index] ?? 0);
            if ($itemId && $qty > 0) {
                $lines[] = [
                    'item_id' => $itemId,
                    'qty' => $qty,
                    'cost' => $cost,
                    'line_total' => $qty * $cost,
                ];
            }
        }

        if (empty($lines)) {
            abort(422, 'At least one line is required');
        }

        return [
            'po_no' => $validated['po_no'] ?? null,
            'date' => $validated['date'],
            'supplier_id' => $validated['supplier_id'],
            'lines' => $lines,
        ];
    }

    public function restore(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $order = PurchaseOrder::withTrashed()->findOrFail($id);
        $order->restore();
        $this->logAction('restore', 'purchase_order', $order->id);

        return redirect()->route('purchase-orders.index', ['scope' => 'all'])->with('success', 'Purchase order restored');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $order = PurchaseOrder::withTrashed()->findOrFail($id);
        $order->forceDelete();
        $this->logAction('force-delete', 'purchase_order', $id);

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order permanently deleted');
    }

    private function syncLines(PurchaseOrder $order, array $lines, bool $replace = false): float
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
