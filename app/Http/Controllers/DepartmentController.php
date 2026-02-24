<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $scope = $request->string('scope')->toString();

        $departments = Department::query()
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($request->user()?->isSuperadmin() && $scope === 'deleted', fn ($query) => $query->onlyTrashed())
            ->when($request->user()?->isSuperadmin() && $scope === 'all', fn ($query) => $query->withTrashed())
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('departments.index', compact('departments', 'search', 'scope'));
    }

    public function create(): View
    {
        return view('departments.create');
    }

    public function store(DepartmentRequest $request): RedirectResponse
    {
        Department::create($request->validated());
        $this->logAction('create', 'department', null, ['name' => $request->name]);

        return redirect()->route('departments.index')->with('success', 'Department created');
    }

    public function edit(Department $department): View
    {
        return view('departments.edit', compact('department'));
    }

    public function update(DepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update($request->validated());
        $this->logAction('update', 'department', $department->id, ['name' => $department->name]);

        return redirect()->route('departments.index')->with('success', 'Department updated');
    }

    public function destroy(Department $department): RedirectResponse
    {
        Gate::authorize('admin-or-superadmin');

        $department->delete();
        $this->logAction('delete', 'department', $department->id, ['name' => $department->name]);

        return redirect()->route('departments.index')->with('success', 'Department deleted');
    }

    public function restore(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $department = Department::withTrashed()->findOrFail($id);
        $department->restore();
        $this->logAction('restore', 'department', $department->id, ['name' => $department->name]);

        return redirect()->route('departments.index', ['scope' => 'all'])->with('success', 'Department restored');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $department = Department::withTrashed()->findOrFail($id);
        $department->forceDelete();
        $this->logAction('force-delete', 'department', $id, ['name' => $department->name]);

        return redirect()->route('departments.index')->with('success', 'Department permanently deleted');
    }
}
