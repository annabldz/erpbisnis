<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $scope = $request->string('scope')->toString();

        $categories = Category::query()
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when($request->user()?->isSuperadmin() && $scope === 'deleted', fn ($query) => $query->onlyTrashed())
            ->when($request->user()?->isSuperadmin() && $scope === 'all', fn ($query) => $query->withTrashed())
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search', 'scope'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());
        $this->logAction('create', 'category', null, ['name' => $request->name]);

        return redirect()->route('categories.index')->with('success', 'Category created');
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());
        $this->logAction('update', 'category', $category->id, ['name' => $category->name]);

        return redirect()->route('categories.index')->with('success', 'Category updated');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('admin-or-superadmin');

        $category->delete();
        $this->logAction('delete', 'category', $category->id, ['name' => $category->name]);

        return redirect()->route('categories.index')->with('success', 'Category deleted');
    }

    public function restore(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();
        $this->logAction('restore', 'category', $category->id, ['name' => $category->name]);

        return redirect()->route('categories.index', ['scope' => 'all'])->with('success', 'Category restored');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $category = Category::withTrashed()->findOrFail($id);
        $category->forceDelete();
        $this->logAction('force-delete', 'category', $id, ['name' => $category->name]);

        return redirect()->route('categories.index')->with('success', 'Category permanently deleted');
    }
}
