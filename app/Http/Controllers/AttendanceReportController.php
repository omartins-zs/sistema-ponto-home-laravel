<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceReportFilterRequest;
use App\Services\Report\AttendanceReportService;
use Illuminate\View\View;

class AttendanceReportController extends Controller
{
    public function __construct(
        private readonly AttendanceReportService $attendanceReportService,
    ) {}

    public function index(AttendanceReportFilterRequest $request): View
    {
        $viewer = $request->user();
        $report = [];

        if ($request->isMethod('post')) {
            $report = $this->attendanceReportService->build($viewer, $request->toDto());
        }

        return view('report.index', [
            'report' => $report,
            'collaborators' => $this->attendanceReportService->availableCollaborators($viewer),
            'departments' => $this->attendanceReportService->availableDepartments($viewer),
            'canFilter' => $viewer->can('report.filter'),
            'filters' => $request->validated(),
        ]);
    }
}
