<x-app-layout>
    <x-slot name="title">System Reports</x-slot>
    <x-slot name="header">
        <h1 class="text-3xl font-extrabold tracking-tight">System Reports</h1>
        <p class="mt-2 text-sm" style="color: var(--text-secondary);">Review account totals and recorded system activity.</p>
    </x-slot>

    <div class="space-y-6">
        <x-card title="Accounts and access">
            <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <x-dashboard.stat-card title="Total users" :value="number_format($data['total_users'])" icon="users" />
                <x-dashboard.stat-card title="Active users" :value="number_format($data['active_users'])" icon="check-circle" />
                <x-dashboard.stat-card title="Roles" :value="number_format($data['total_roles'])" icon="users" />
                <x-dashboard.stat-card title="Permissions" :value="number_format($data['total_permissions'])" icon="document" />
            </div>
        </x-card>

        <x-card title="Recorded activity">
            <form method="GET" action="{{ route('reports.system') }}" class="mb-5 grid items-end gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div>
                    <x-input-label for="start_date" value="From date" />
                    <x-text-input id="start_date" name="start_date" type="date" class="mt-1 w-full"
                        :value="$filters['start_date'] ?? ''" :aria-invalid="$errors->has('start_date') ? 'true' : null"
                        :aria-describedby="$errors->has('start_date') ? 'start-date-error' : null" />
                    <x-input-error id="start-date-error" :messages="$errors->get('start_date')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="end_date" value="Through date" />
                    <x-text-input id="end_date" name="end_date" type="date" class="mt-1 w-full"
                        :value="$filters['end_date'] ?? ''" :aria-invalid="$errors->has('end_date') ? 'true' : null"
                        :aria-describedby="$errors->has('end_date') ? 'end-date-error' : null" />
                    <x-input-error id="end-date-error" :messages="$errors->get('end_date')" class="mt-2" />
                </div>
                <div class="flex flex-wrap items-center gap-3 sm:col-span-2 xl:col-span-1 xl:pb-1">
                    <x-primary-button>Apply dates</x-primary-button>
                    <a href="{{ route('reports.system') }}" class="text-sm font-semibold underline underline-offset-4" style="color: var(--link-color);">Clear dates</a>
                </div>
            </form>
            <div class="grid gap-3 sm:grid-cols-2">
                <x-dashboard.stat-card title="Activity logs" :value="number_format($data['activity_logs'])" icon="document" />
                <x-dashboard.stat-card title="Audit events" :value="number_format($data['audit_trails'])" icon="chart" />
            </div>
            <a href="{{ route('activity-logs.index', array_filter($filters)) }}" class="mt-4 inline-block text-sm font-semibold underline underline-offset-4" style="color: var(--link-color);">View activity records</a>
        </x-card>
    </div>
</x-app-layout>