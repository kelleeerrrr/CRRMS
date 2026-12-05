<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index()
    {
        $statistics = $this->reportService->getReportStatistics();

        return view('reports.index', compact('statistics'));
    }

    public function reservations(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date', 'status', 'user_id', 'facility_id']);
        $data = $this->reportService->generateReservationReport($filters);
        $users = \App\Models\User::all();
        $facilities = \App\Models\Facility::all();

        return view('reports.reservations', compact('data', 'users', 'facilities', 'filters'));
    }

    public function exportReservations(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date', 'status', 'user_id', 'facility_id']);
        return $this->reportService->exportReservationReport($filters);
    }

    public function equipment(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date', 'status', 'user_id']);
        $data = $this->reportService->generateEquipmentReport($filters);
        $users = \App\Models\User::all();

        return view('reports.equipment', compact('data', 'users', 'filters'));
    }

    public function exportEquipment(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date', 'status', 'user_id']);
        return $this->reportService->exportEquipmentReport($filters);
    }

    public function inventory(Request $request)
    {
        $filters = $request->only(['category', 'location_id', 'low_stock']);
        $data = $this->reportService->generateInventoryReport($filters);
        $locations = \App\Models\Location::all();

        return view('reports.inventory', compact('data', 'locations', 'filters'));
    }

    public function exportInventory(Request $request)
    {
        $filters = $request->only(['category', 'location_id', 'low_stock']);
        return $this->reportService->exportInventoryReport($filters);
    }

    public function usage(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date']);
        $data = $this->reportService->generateUsageReport($filters);

        return view('reports.usage', compact('data', 'filters'));
    }

    public function exportUsage(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date']);
        return $this->reportService->exportUsageReport($filters);
    }

    public function department(Request $request)
    {
        $filters = $request->only(['department_id']);
        $data = $this->reportService->generateDepartmentReport($filters);
        $departments = \App\Models\Department::all();

        return view('reports.department', compact('data', 'departments', 'filters'));
    }

    public function exportDepartment(Request $request)
    {
        $filters = $request->only(['department_id']);
        return $this->reportService->exportDepartmentReport($filters);
    }

    // Admin Reports - Reports and Analytics focus
    public function facilityReservations(Request $request)
    {
        abort_unless($request->user()->hasRole('admin'), 403);

        $filters = $request->only(['start_date', 'end_date', 'status', 'user_id', 'facility_id']);
        $data = $this->reportService->generateReservationReport($filters);
        $users = \App\Models\User::all();
        $facilities = \App\Models\Facility::all();

        return view('reports.facility-reservations', compact('data', 'users', 'facilities', 'filters'));
    }

    public function equipmentBorrowing(Request $request)
    {
        abort_unless($request->user()->hasRole('admin'), 403);

        $filters = $request->only(['start_date', 'end_date', 'status', 'user_id', 'category']);
        $data = $this->reportService->generateEquipmentReport($filters);
        $users = \App\Models\User::all();

        return view('reports.equipment-borrowing', compact('data', 'users', 'filters'));
    }

    public function resourceUtilization(Request $request)
    {
        abort_unless($request->user()->hasRole('admin'), 403);

        $filters = $request->only(['start_date', 'end_date', 'owner_type', 'category', 'availability']);
        $data = $this->reportService->generateUsageReport($filters);

        return view('reports.resource-utilization', compact('data', 'filters'));
    }

    public function maintenanceService(Request $request)
    {
        $filters = $request->only(['status', 'type', 'start_date', 'end_date']);
        $maintenanceData = \App\Models\MaintenanceRequest::when($filters['status'] ?? null, fn($q) => $q->where('status', $filters['status']))
            ->when($filters['type'] ?? null, fn($q) => $q->where('type', $filters['type']))
            ->when($filters['start_date'] ?? null, fn($q) => $q->where('created_at', '>=', $filters['start_date']))
            ->when($filters['end_date'] ?? null, fn($q) => $q->where('created_at', '<=', $filters['end_date']))
            ->with(['requestable', 'assignedTo'])
            ->get();

        $serviceData = \App\Models\ServiceRequest::when($filters['status'] ?? null, fn($q) => $q->where('status', $filters['status']))
            ->when($filters['start_date'] ?? null, fn($q) => $q->where('created_at', '>=', $filters['start_date']))
            ->when($filters['end_date'] ?? null, fn($q) => $q->where('created_at', '<=', $filters['end_date']))
            ->with(['requestable', 'assignedTo'])
            ->get();

        return view('reports.maintenance-service', compact('maintenanceData', 'serviceData', 'filters'));
    }

    // Admin Exports
    public function exportBorrowing(Request $request)
    {
        abort_unless($request->user()->hasRole('admin'), 403);

        $filters = $request->only(['start_date', 'end_date', 'status', 'user_id']);
        return $this->reportService->exportEquipmentReport($filters);
    }

    public function exportResources(Request $request)
    {
        abort_unless($request->user()->hasRole('admin'), 403);

        $filters = $request->only(['start_date', 'end_date']);
        return $this->reportService->exportUsageReport($filters);
    }

    // Super Admin System Reports
    public function system(Request $request)
    {
        $this->authorize('super-admin');

        $filters = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $data = [
            'total_users' => \App\Models\User::count(),
            'active_users' => \App\Models\User::where('status', 'active')->count(),
            'total_roles' => \App\Models\Role::count(),
            'total_permissions' => \App\Models\Permission::count(),
            'activity_logs' => \App\Models\ActivityLog::when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
                ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
                ->count(),
            'audit_trails' => \App\Models\AuditTrail::when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
                ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
                ->count(),
        ];

        return view('reports.system', compact('data', 'filters'));
    }
}
