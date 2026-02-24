<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockTransactionRequest;
use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $itemId = $request->integer('item_id');
        $from = $request->date('from');
        $to = $request->date('to');

        $transactions = StockTransaction::with('item')
            ->when($itemId, fn ($q) => $q->where('item_id', $itemId))
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->orderByDesc('date')
            ->paginate(10)
            ->withQueryString();

        $items = Item::orderBy('name')->get();

        return view('stock-transactions.index', compact('transactions', 'items', 'itemId', 'from', 'to'));
    }

    public function create(): View
    {
        $items = Item::orderBy('name')->get();

        return view('stock-transactions.create', compact('items'));
    }

    public function store(StockTransactionRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();
            $item = Item::lockForUpdate()->findOrFail($data['item_id']);

            $this->applyStockChange($item, $data['type'], $data['qty']);

            StockTransaction::create($data);
        });

        return redirect()->route('stock-transactions.index')->with('success', 'Transaction recorded');
    }

    public function edit(StockTransaction $stockTransaction): View
    {
        $items = Item::orderBy('name')->get();

        return view('stock-transactions.edit', [
            'transaction' => $stockTransaction,
            'items' => $items,
        ]);
    }

    public function update(StockTransactionRequest $request, StockTransaction $stockTransaction): RedirectResponse
    {
        DB::transaction(function () use ($request, $stockTransaction) {
            $data = $request->validated();

            $itemOriginal = Item::lockForUpdate()->findOrFail($stockTransaction->item_id);
            $this->applyStockChange($itemOriginal, $stockTransaction->type, $stockTransaction->qty, revert: true);

            $itemNew = Item::lockForUpdate()->findOrFail($data['item_id']);
            $this->applyStockChange($itemNew, $data['type'], $data['qty']);

            $stockTransaction->update($data);
        });

        return redirect()->route('stock-transactions.index')->with('success', 'Transaction updated');
    }

    public function destroy(StockTransaction $stockTransaction): RedirectResponse
    {
        DB::transaction(function () use ($stockTransaction) {
            $item = Item::lockForUpdate()->findOrFail($stockTransaction->item_id);
            $this->applyStockChange($item, $stockTransaction->type, $stockTransaction->qty, revert: true);
            $stockTransaction->delete();
        });

        return redirect()->route('stock-transactions.index')->with('success', 'Transaction deleted');
    }

    private function applyStockChange(Item $item, string $type, int $qty, bool $revert = false): void
    {
        $delta = $type === 'stock_in' ? $qty : -$qty;
        if ($revert) {
            $delta = -$delta;
        }

        $newQty = $item->stock_quantity + $delta;

        if ($newQty < 0) {
            abort(422, 'Cannot reduce stock below zero.');
        }

        $item->stock_quantity = $newQty;
        $item->save();
    }
}
