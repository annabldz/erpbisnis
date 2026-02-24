<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRequest;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $employeeId = $request->integer('employee_id');
        $from = $request->date('from');
        $to = $request->date('to');

        $records = Attendance::with('employee')
            ->when($employeeId, fn ($q) => $q->where('employee_id', $employeeId))
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->orderByDesc('date')
            ->paginate(10)
            ->withQueryString();

        $employees = Employee::orderBy('name')->get();

        return view('attendance.index', compact('records', 'employees', 'employeeId', 'from', 'to'));
    }

    public function create(): View
    {
        $employees = Employee::orderBy('name')->get();
        return view('attendance.create', compact('employees'));
    }

    public function store(AttendanceRequest $request): RedirectResponse
    {
        Attendance::create($request->validated());
        return redirect()->route('attendance.index')->with('success', 'Attendance recorded');
    }

    public function edit(Attendance $attendance): View
    {
        $employees = Employee::orderBy('name')->get();
        return view('attendance.edit', [
            'record' => $attendance,
            'employees' => $employees,
        ]);
    }

    public function update(AttendanceRequest $request, Attendance $attendance): RedirectResponse
    {
        $attendance->update($request->validated());
        return redirect()->route('attendance.index')->with('success', 'Attendance updated');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        $attendance->delete();
        return redirect()->route('attendance.index')->with('success', 'Attendance deleted');
    }
}
