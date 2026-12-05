<x-app-layout>
    <x-slot name="title">Audit Trails</x-slot>
    <x-slot name="header">
        <h1 class="text-3xl font-extrabold tracking-tight">Audit Trails</h1>
        <p class="mt-2 text-sm" style="color: var(--text-secondary);">Review recorded changes to system records.</p>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <x-dashboard.stat-card title="Total events" :value="number_format($statistics['total'])" icon="document" />
            <x-dashboard.stat-card title="Today" :value="number_format($statistics['today'])" icon="clock" />
            <x-dashboard.stat-card title="This week" :value="number_format($statistics['this_week'])" icon="calendar" />
            <x-dashboard.stat-card title="This month" :value="number_format($statistics['this_month'])" icon="chart" />
        </div>

        <x-card title="Filters">
            <form method="GET" action="{{ route('audit-trails.index') }}" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div>
                    <x-input-label for="search" value="Search" />
                    <x-text-input id="search" name="search" maxlength="255" class="mt-1 w-full" :value="$filters['search'] ?? ''" placeholder="Table, record ID, or user name" />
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
                    <x-text-input id="action" name="action" maxlength="255" class="mt-1 w-full" :value="$filters['action'] ?? ''" placeholder="e.g. updated" />
                </div>
                <div>
                    <x-input-label for="table_name" value="Table" />
                    <x-text-input id="table_name" name="table_name" maxlength="255" class="mt-1 w-full" :value="$filters['table_name'] ?? $filters['model_type'] ?? ''" />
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
                    <a href="{{ route('audit-trails.index') }}" class="text-sm font-semibold underline underline-offset-4" style="color: var(--link-color);">Clear filters</a>
                </div>
            </form>
        </x-card>

        <x-card title="Audit records">
            @if ($auditTrails->isEmpty())
                <x-empty-state title="No audit records found" description="Changes matching these filters will appear here." />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead style="color: var(--text-secondary);">
                            <tr>
                                <th scope="col" class="px-3 py-3">Time</th>
                                <th scope="col" class="px-3 py-3">User</th>
                                <th scope="col" class="px-3 py-3">Action</th>
                                <th scope="col" class="px-3 py-3">Table</th>
                                <th scope="col" class="px-3 py-3">Record ID</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($auditTrails as $auditTrail)
                                <tr class="border-t align-top" style="border-color: var(--card-border);">
                                    <td class="whitespace-nowrap px-3 py-3">
                                        <a href="{{ route('audit-trails.show', $auditTrail) }}" class="font-semibold underline underline-offset-4" style="color: var(--link-color);">{{ $auditTrail->created_at?->format('M j, Y g:i A') ?? 'View record' }}</a>
                                    </td>
                                    <td class="px-3 py-3">{{ $auditTrail->user?->name ?? 'Unavailable' }}</td>
                                    <td class="px-3 py-3 font-medium">{{ $auditTrail->action }}</td>
                                    <td class="px-3 py-3">{{ $auditTrail->table_name }}</td>
                                    <td class="min-w-[10rem] break-words px-3 py-3">{{ $auditTrail->record_id }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            @if ($auditTrails->hasPages())
                <div class="mt-5">{{ $auditTrails->withQueryString()->links() }}</div>
            @endif
        </x-card>
    </div>
</x-app-layout>