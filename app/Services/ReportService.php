<?php

namespace App\Services;

use App\Models\FacilityReservation;
use App\Models\EquipmentBorrowRequest;
use App\Models\Inventory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReservationReportExport;
use App\Exports\EquipmentReportExport;
use App\Exports\InventoryReportExport;
use App\Exports\UsageReportExport;
use App\Exports\DepartmentReportExport;

class ReportService
{
    public function generateReservationReport(array $filters = [])
    {
        $query = FacilityReservation::with(['facility', 'user']);

        if (isset($filters['start_date'])) {
            $query->where('start_time', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('end_time', '<=', $filters['end_date']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['facility_id'])) {
            $query->where('facility_id', $filters['facility_id']);
        }

        $reservations = $query->orderBy('created_at', 'desc')->get();

        return [
            'reservations' => $reservations,
            'total' => $reservations->count(),
            'approved' => $reservations->where('status', 'approved')->count(),
            'pending' => $reservations->where('status', 'pending')->count(),
            'rejected' => $reservations->where('status', 'rejected')->count(),
            'cancelled' => $reservations->where('status', 'cancelled')->count(),
        ];
    }

    public function generateEquipmentReport(array $filters = [])
    {
        $query = EquipmentBorrowRequest::with(['items.equipment', 'user']);

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['category'])) {
            $query->whereHas('items.equipment', function ($q) use ($filters) {
                $q->where('category', $filters['category']);
            });
        }

        $requests = $query->orderBy('created_at', 'desc')->get();

        // Calculate overdue count
        $overdue = $requests->where('status', 'in_use')
            ->where('return_date', '<', now())
            ->count();

        return [
            'requests' => $requests,
            'total' => $requests->count(),
            'approved' => $requests->where('status', 'approved')->count(),
            'pending' => $requests->where('status', 'pending')->count(),
            'in_use' => $requests->where('status', 'in_use')->count(),
            'returned' => $requests->where('status', 'returned')->count(),
            'rejected' => $requests->where('status', 'rejected')->count(),
            'overdue' => $overdue,
        ];
    }

    public function generateInventoryReport(array $filters = [])
    {
        $query = Inventory::with(['item', 'location']);

        if (isset($filters['category'])) {
            $query->whereHas('item', function ($q) use ($filters) {
                $q->where('category', $filters['category']);
            });
        }

        if (isset($filters['location_id'])) {
            $query->where('location_id', $filters['location_id']);
        }

        if (isset($filters['low_stock'])) {
            $query->where('quantity', '<=', DB::raw('min_stock'));
        }

        return $query->orderBy('quantity', 'asc')->get();
    }

    public function generateUsageReport(array $filters = [])
    {
        $query = \App\Models\Resource::with(['owner', 'borrowRequests']);

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        if (isset($filters['owner_type'])) {
            $query->where('owner_type', $filters['owner_type']);
        }

        if (isset($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['availability'])) {
            if ($filters['availability'] === 'available') {
                $query->where('status', 'available')->where('available_quantity', '>', 0);
            } elseif ($filters['availability'] === 'unavailable') {
                $query->where(function ($q) {
                    $q->where('status', '!=', 'available')->orWhere('available_quantity', '<=', 0);
                });
            }
        }

        $resources = $query->orderBy('created_at', 'desc')->get();

        return [
            'resources' => $resources,
            'total' => $resources->count(),
            'school_owned' => $resources->where('owner_type', 'school')->count(),
            'user_owned' => $resources->where('owner_type', 'user')->count(),
            'available' => $resources->where('status', 'available')->where('available_quantity', '>', 0)->count(),
            'unavailable' => $resources->where(function ($r) {
                return $r->status !== 'available' || $r->available_quantity <= 0;
            })->count(),
        ];
    }

    public function generateDepartmentReport(array $filters = [])
    {
        $usersByDepartment = User::selectRaw('department_id, COUNT(*) as total_users')
            ->whereNotNull('department_id')
            ->with('department')
            ->groupBy('department_id')
            ->get();

        $reservationsByDepartment = FacilityReservation::selectRaw('department_id, COUNT(*) as total_reservations')
            ->join('users', 'facility_reservations.user_id', '=', 'users.id')
            ->whereNotNull('users.department_id')
            ->groupBy('users.department_id')
            ->get();

        return [
            'users' => $usersByDepartment,
            'reservations' => $reservationsByDepartment,
        ];
    }

    public function exportReservationReport(array $filters = [])
    {
        $data = $this->generateReservationReport($filters);
        
        Log::info('Reservation report exported', [
            'filters' => $filters,
            'count' => $data['reservations']->count(),
        ]);

        return Excel::download(new ReservationReportExport($data['reservations']), 'reservations-report.xlsx');
    }

    public function exportEquipmentReport(array $filters = [])
    {
        $data = $this->generateEquipmentReport($filters);
        
        Log::info('Equipment report exported', [
            'filters' => $filters,
            'count' => $data['requests']->count(),
        ]);

        return Excel::download(new EquipmentReportExport($data['requests']), 'equipment-report.xlsx');
    }

    public function exportInventoryReport(array $filters = [])
    {
        $data = $this->generateInventoryReport($filters);
        
        Log::info('Inventory report exported', [
            'filters' => $filters,
            'count' => is_countable($data) ? count($data) : 0,
        ]);

        return Excel::download(new InventoryReportExport($data), 'inventory-report.xlsx');
    }

    public function exportUsageReport(array $filters = [])
    {
        $data = $this->generateUsageReport($filters);
        
        Log::info('Usage report exported', [
            'filters' => $filters,
        ]);

        return Excel::download(new UsageReportExport($data), 'usage-report.xlsx');
    }

    public function exportDepartmentReport(array $filters = [])
    {
        $data = $this->generateDepartmentReport($filters);
        
        Log::info('Department report exported', [
            'filters' => $filters,
        ]);

        return Excel::download(new DepartmentReportExport($data), 'department-report.xlsx');
    }

    public function getReportStatistics(): array
    {
        return [
            'total_reservations' => FacilityReservation::count(),
            'active_reservations' => FacilityReservation::where('status', 'approved')->count(),
            'total_borrows' => EquipmentBorrowRequest::count(),
            'active_borrows' => EquipmentBorrowRequest::where('status', 'borrowed')->count(),
            'total_inventory' => Inventory::sum('quantity'),
            'low_stock_items' => Inventory::where('quantity', '<=', DB::raw('min_stock'))->count(),
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
        ];
    }
}
