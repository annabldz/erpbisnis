<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $departmentId = $request->integer('department_id');
        $scope = $request->string('scope')->toString();

        $employees = Employee::with('department')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
            ->when($request->user()?->isSuperadmin() && $scope === 'deleted', fn ($query) => $query->onlyTrashed())
            ->when($request->user()?->isSuperadmin() && $scope === 'all', fn ($query) => $query->withTrashed())
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments', 'search', 'departmentId', 'scope'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();
        return view('employees.create', compact('departments'));
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        Employee::create($request->validated());
        $this->logAction('create', 'employee', null, ['name' => $request->name]);
        return redirect()->route('employees.index')->with('success', 'Employee created');
    }

    public function edit(Employee $employee): View
    {
        $departments = Department::orderBy('name')->get();
        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validated());
        $this->logAction('update', 'employee', $employee->id, ['name' => $employee->name]);
        return redirect()->route('employees.index')->with('success', 'Employee updated');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        Gate::authorize('admin-or-superadmin');

        $employee->delete();
        $this->logAction('delete', 'employee', $employee->id, ['name' => $employee->name]);
        return redirect()->route('employees.index')->with('success', 'Employee deleted');
    }

    public function restore(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $employee = Employee::withTrashed()->findOrFail($id);
        $employee->restore();
        $this->logAction('restore', 'employee', $employee->id, ['name' => $employee->name]);

        return redirect()->route('employees.index', ['scope' => 'all'])->with('success', 'Employee restored');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Gate::authorize('restore-force');

        $employee = Employee::withTrashed()->findOrFail($id);
        $employee->forceDelete();
        $this->logAction('force-delete', 'employee', $id, ['name' => $employee->name]);

        return redirect()->route('employees.index')->with('success', 'Employee permanently deleted');
    }
}
