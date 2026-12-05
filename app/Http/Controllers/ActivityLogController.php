<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityLog;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', ActivityLog::class);

        $filters = $request->validate([
            'user_id' => ['nullable', 'uuid'],
            'action' => ['nullable', 'string', 'max:255'],
            'module' => ['nullable', 'string', 'max:255'],
            'model_type' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $activityLogs = $this->activityLogService->getActivityLogs($filters);
        $statistics = $this->activityLogService->getActivityStatistics();
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('activity-logs.index', compact('activityLogs', 'statistics', 'users', 'filters'));
    }

    public function show(ActivityLog $activityLog)
    {
        $this->authorize('view', $activityLog);

        $activityLog->load('user');

        return view('activity-logs.show', compact('activityLog'));
    }

    public function store(StoreActivityLog $request)
    {
        try {
            $activityLog = $this->activityLogService->logActivity(
                $request->validated(),
                auth()->user()
            );

            return back()
                ->with('success', 'Activity logged successfully.');
        } catch (\Exception $e) {
            return back()
                ->with('error', $e->getMessage());
        }
    }

    public function cleanup()
    {
        $this->authorize('delete', ActivityLog::class);

        try {
            $count = $this->activityLogService->cleanupOldLogs();

            return back()
                ->with('success', "Cleaned up {$count} old activity logs.");
        } catch (\Exception $e) {
            return back()
                ->with('error', $e->getMessage());
        }
    }
}
