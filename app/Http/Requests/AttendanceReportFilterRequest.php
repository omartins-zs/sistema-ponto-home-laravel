<?php

namespace App\Http\Requests;

use App\DTOs\Report\ReportFilterData;
use Illuminate\Foundation\Http\FormRequest;

class AttendanceReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('report.viewAny');
    }

    public function rules(): array
    {
        return [
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'department_ids' => ['nullable', 'array'],
            'department_ids.*' => ['integer', 'exists:departments,id'],
        ];
    }

    public function toDto(): ReportFilterData
    {
        return new ReportFilterData(
            startDate: $this->input('start_date', now()->subDays(7)->toDateString()),
            endDate: $this->input('end_date', now()->toDateString()),
            userId: $this->integer('user_id') ?: null,
            departmentIds: array_map('intval', $this->input('department_ids', [])),
        );
    }
}
