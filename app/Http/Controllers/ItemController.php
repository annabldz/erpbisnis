<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $categoryId = $request->integer('category_id');
        $scope = $request->string('scope')->toString();

        $items = Item::with('category')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($request->user()?->isSuperadmin() && $scope === 'deleted', fn ($query) => $query->onlyTrashed())
            ->when($request->user()?->isSuperadmin() && $scope === 'all', fn ($query) => $query->withTrashed())
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('items.index', compact('items', 'categories', 'search', 'categoryId', 'scope'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('items.create', compact('categories'));
    }

    public function store(ItemRequest $request): RedirectResponse
    {
        Item::create($request->validated());
        $this->logAction('create', 'item', null, ['name' => $request->name]);

        return redirect()->route('items.index')->with('success', 'Item created');
    }

    public function show(Item $item): View
    {
        $item->load('category');

        return view('items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());
        $this->logAction('update', 'item', $item->id, ['name' => $item->name]);

        return redirect()->route('items.index')->with('success', 'Item updated');
    }

    public function destroy(Item $item): RedirectResponse
    {
        Gate::authorize('admin-or-superadmin');

        $item->delete();
        $this->logAction('delete', 'item', $item->id, ['name' => $item->name]);

        return redirect()->route('items.index')->with('success', 'Item deleted');
    }

    public function restore(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $item = Item::withTrashed()->findOrFail($id);
        $item->restore();
        $this->logAction('restore', 'item', $item->id, ['name' => $item->name]);

        return redirect()->route('items.index', ['scope' => 'all'])->with('success', 'Item restored');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $item = Item::withTrashed()->findOrFail($id);
        $item->forceDelete();
        $this->logAction('force-delete', 'item', $id, ['name' => $item->name]);

        return redirect()->route('items.index')->with('success', 'Item permanently deleted');
    }
}
