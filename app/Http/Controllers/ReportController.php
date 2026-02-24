<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Contact;
use App\Models\StockTransaction;
use App\Models\SalesOrder;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function stockTransactions(Request $request): View
    {
        $itemId = $request->integer('item_id');
        $from = $request->date('from');
        $to = $request->date('to');

        $transactions = StockTransaction::with('item')
            ->when($itemId, fn ($q) => $q->where('item_id', $itemId))
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->orderByDesc('date')
            ->paginate(15)
            ->withQueryString();

        $items = Item::orderBy('name')->get();

        return view('reports.stock-transactions', compact('transactions', 'items', 'itemId', 'from', 'to'));
    }

    public function salesOrders(Request $request): View
    {
        $customerId = $request->integer('customer_id');
        $status = $request->string('status')->toString();
        $from = $request->date('from');
        $to = $request->date('to');

        $orders = SalesOrder::with('customer')
            ->when($customerId, fn ($q) => $q->where('customer_id', $customerId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->orderByDesc('date')
            ->paginate(15)
            ->withQueryString();

        $customers = Contact::where('type', 'customer')->orderBy('name')->get();

        return view('reports.sales-orders', compact('orders', 'customers', 'customerId', 'status', 'from', 'to'));
    }

    public function purchaseOrders(Request $request): View
    {
        $supplierId = $request->integer('supplier_id');
        $status = $request->string('status')->toString();
        $from = $request->date('from');
        $to = $request->date('to');

        $orders = PurchaseOrder::with('supplier')
            ->when($supplierId, fn ($q) => $q->where('supplier_id', $supplierId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->orderByDesc('date')
            ->paginate(15)
            ->withQueryString();

        $suppliers = Contact::where('type', 'supplier')->orderBy('name')->get();

        return view('reports.purchase-orders', compact('orders', 'suppliers', 'supplierId', 'status', 'from', 'to'));
    }
}
