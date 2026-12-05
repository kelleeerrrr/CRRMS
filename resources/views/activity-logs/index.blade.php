<x-app-layout>
    <x-slot name="title">Activity Logs</x-slot>
    <x-slot name="header">
        <h1 class="text-3xl font-extrabold tracking-tight">Activity Logs</h1>
        <p class="mt-2 text-sm" style="color: var(--text-secondary);">Review recorded account and system activity.</p>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <x-dashboard.stat-card title="Total events" :value="number_format($statistics['total'])" icon="document" />
            <x-dashboard.stat-card title="Today" :value="number_format($statistics['today'])" icon="clock" />
            <x-dashboard.stat-card title="This week" :value="number_format($statistics['this_week'])" icon="calendar" />
            <x-dashboard.stat-card title="This month" :value="number_format($statistics['this_month'])" icon="chart" />
        </div>

        <x-card title="Filters">
            <form method="GET" action="{{ route('activity-logs.index') }}" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div>
                    <x-input-label for="search" value="Search" />
                    <x-text-input id="search" name="search" maxlength="255" class="mt-1 w-full" :value="$filters['search'] ?? ''" placeholder="Description or user name" />
                </div>
                <div>
                    <x-input-label for="user_id" value="User" />
                    <select id="user_id" name="user_id" class="mt-1 w-full rounded-md border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                        <option value="">All users</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(($filters['user_id'] ?? null) === $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="action" value="Action" />
                    <x-text-input id="action" name="action" maxlength="255" class="mt-1 w-full" :value="$filters['action'] ?? ''" placeholder="e.g. login" />
                </div>
                <div>
                    <x-input-label for="module" value="Module" />
                    <x-text-input id="module" name="module" maxlength="255" class="mt-1 w-full" :value="$filters['module'] ?? $filters['model_type'] ?? ''" />
                </div>
                <div>
                    <x-input-label for="start_date" value="From date" />
                    <x-text-input id="start_date" name="start_date" type="date" class="mt-1 w-full" :value="$filters['start_date'] ?? ''" />
                </div>
                <div>
                    <x-input-label for="end_date" value="Through date" />
                    <x-text-input id="end_date" name="end_date" type="date" class="mt-1 w-full" :value="$filters['end_date'] ?? ''" />
                </div>
                <div class="flex flex-wrap items-center gap-4 sm:col-span-2 xl:col-span-3">
                    <x-primary-button>Apply filters</x-primary-button>
                    <a href="{{ route('activity-logs.index') }}" class="text-sm font-semibold underline underline-offset-4" style="color: var(--link-color);">Clear filters</a>
                </div>
            </form>
        </x-card>

        <x-card title="Activity records">
            @if ($activityLogs->isEmpty())
                <x-empty-state title="No activity records found" description="Activity matching these filters will appear here." />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead style="color: var(--text-secondary);">
                            <tr>
                                <th scope="col" class="px-3 py-3">Time</th>
                                <th scope="col" class="px-3 py-3">User</th>
                                <th scope="col" class="px-3 py-3">Action</th>
                                <th scope="col" class="px-3 py-3">Module</th>
                                <th scope="col" class="px-3 py-3">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activityLogs as $log)
                                <tr class="border-t align-top" style="border-color: var(--card-border);">
                                    <td class="whitespace-nowrap px-3 py-3">
                                        <a href="{{ route('activity-logs.show', $log) }}" class="font-semibold underline underline-offset-4" style="color: var(--link-color);">{{ $log->created_at?->format('M j, Y g:i A') ?? 'View record' }}</a>
                                    </td>
                                    <td class="px-3 py-3">{{ $log->user?->name ?? 'Unavailable' }}</td>
                                    <td class="px-3 py-3 font-medium">{{ $log->action }}</td>
                                    <td class="px-3 py-3">{{ $log->module }}</td>
                                    <td class="min-w-[10rem] break-words px-3 py-3">{{ Str::limit($log->description ?? '', 140) ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            @if ($activityLogs->hasPages())
                <div class="mt-5">{{ $activityLogs->withQueryString()->links() }}</div>
            @endif
        </x-card>
    </div>
</x-app-layout>