<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('attendance')?->id;
        $employeeId = $this->input('employee_id');

        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => [
                'required',
                'date',
                Rule::unique('attendance', 'date')->ignore($id)->where(fn ($q) => $q->where('employee_id', $employeeId)),
            ],
            'status' => ['required', Rule::in(['present', 'absent', 'leave'])],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
