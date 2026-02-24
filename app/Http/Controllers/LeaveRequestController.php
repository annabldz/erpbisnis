<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveRequestRequest;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $employeeId = $request->integer('employee_id');

        $requests = LeaveRequest::with('employee')
            ->when($employeeId, fn ($q) => $q->where('employee_id', $employeeId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $employees = Employee::orderBy('name')->get();

        return view('leave-requests.index', compact('requests', 'employees', 'status', 'employeeId'));
    }

    public function create(): View
    {
        $employees = Employee::orderBy('name')->get();
        return view('leave-requests.create', compact('employees'));
    }

    public function store(LeaveRequestRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status'] = 'pending';
        LeaveRequest::create($data);

        return redirect()->route('leave-requests.index')->with('success', 'Leave request submitted');
    }

    public function edit(LeaveRequest $leaveRequest): View
    {
        $employees = Employee::orderBy('name')->get();
        return view('leave-requests.edit', [
            'leaveRequest' => $leaveRequest,
            'employees' => $employees,
        ]);
    }

    public function update(LeaveRequestRequest $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $data = $request->validated();
        if (!$request->user()->isAdmin()) {
            $data['status'] = 'pending';
        }

        $leaveRequest->update($data);

        return redirect()->route('leave-requests.index')->with('success', 'Leave request updated');
    }

    public function destroy(LeaveRequest $leaveRequest): RedirectResponse
    {
        $leaveRequest->delete();
        return redirect()->route('leave-requests.index')->with('success', 'Leave request deleted');
    }

    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $leaveRequest->update(['status' => 'approved']);
        return redirect()->route('leave-requests.index')->with('success', 'Leave request approved');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $leaveRequest->update(['status' => 'rejected']);
        return redirect()->route('leave-requests.index')->with('success', 'Leave request rejected');
    }

    private function authorizeAdmin(Request $request): void
    {
        if (!$request->user()?->isAdmin()) {
            abort(403, 'Only admins can approve or reject leave');
        }
    }
}
