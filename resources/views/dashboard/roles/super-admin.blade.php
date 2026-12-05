<div class="account-dashboard space-y-6">
    <section class="account-dashboard-banner relative isolate overflow-hidden rounded-3xl p-6 text-white sm:p-9 xl:pr-[18rem]">
        <div class="relative max-w-2xl">
            <h1 class="text-3xl font-extrabold tracking-tight sm:text-5xl">Super Admin Dashboard</h1>
            <p class="mt-3 text-sm leading-relaxed text-white sm:text-base">Welcome back, {{ auth()->user()->name }}. Manage campus accounts and review system activity.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('users.index') }}" class="account-banner-tile inline-flex min-h-[2.75rem] items-center gap-2 rounded-xl px-4 text-sm font-bold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    <x-heroicon-o-users class="h-5 w-5" aria-hidden="true" />
                    Manage users
                </a>
                <a href="{{ route('activity-logs.index') }}" class="inline-flex min-h-[2.75rem] items-center gap-2 rounded-xl border border-white/40 bg-white/10 px-4 text-sm font-semibold transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    <x-heroicon-o-clipboard-document-list class="h-5 w-5" aria-hidden="true" />
                    Activity logs
                </a>
            </div>
        </div>
        <div class="pointer-events-none absolute right-9 top-1/2 hidden -translate-y-1/2 items-center gap-3 xl:flex" aria-hidden="true">
            <span class="grid h-14 w-14 place-items-center rounded-2xl border border-white/25 bg-white/10 text-white"><x-heroicon-o-users class="h-7 w-7" /></span>
            <span class="account-banner-tile grid h-24 w-24 place-items-center rounded-2xl"><x-heroicon-o-building-office class="h-12 w-12" /></span>
            <span class="grid h-14 w-14 place-items-center rounded-2xl border border-white/25 bg-white/10 text-white"><x-heroicon-o-key class="h-7 w-7" /></span>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-3 min-[480px]:grid-cols-2 xl:grid-cols-4">
        <x-dashboard.stat-card title="Total Users" :value="number_format($stats['total_users'])" icon="users" />
        <x-dashboard.stat-card title="Active Users" :value="number_format($stats['active_users'])" icon="check-circle" />
        <x-dashboard.stat-card title="System Activity Today" :value="number_format($stats['system_activity'])" icon="clock" />
        <x-dashboard.stat-card title="Overall Reports" :value="number_format($stats['overall_reports'])" icon="document" />
    </div>

    <div class="grid items-start gap-6 xl:grid-cols-2">
        <x-card title="User Overview">
            <div class="grid items-center gap-6 sm:grid-cols-2">
                <div class="min-w-0">
                    @if (collect($userOverview['users_by_role'])->sum('y') > 0)
                        <x-dashboard.donut-chart :data="$userOverview['users_by_role']" title="Users by role" :height="190" :text-legend="true" :colors="['#38404d', '#708096', '#a9b4c2', '#596779', '#c3c9d1', '#858f9f']" />
                    @else
                        <div class="account-dashboard-placeholder rounded-xl">
                            <x-empty-state title="No users by role" description="Role assignments will appear here." />
                        </div>
                    @endif
                </div>

                <dl class="divide-y">
                    @foreach (['Total Users' => 'total_users', 'Active Users' => 'active_users', 'Inactive Users' => 'inactive_users'] as $label => $key)
                        <div class="account-detail-row flex items-center justify-between gap-3 py-3">
                            <dt class="text-sm" style="color: var(--text-secondary);">{{ $label }}</dt>
                            <dd class="font-bold tabular-nums">{{ number_format($userOverview[$key]) }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </x-card>

        <x-card title="Roles & Permissions">
            <dl class="mb-4 grid grid-cols-2 gap-3">
                <div class="account-detail-tile rounded-xl p-3">
                    <dt class="text-sm font-semibold" style="color: var(--text-secondary);">Total Roles</dt>
                    <dd class="mt-1 text-xl font-bold tabular-nums">{{ number_format($rolePermissionOverview['total_roles']) }}</dd>
                </div>
                <div class="account-detail-tile rounded-xl p-3">
                    <dt class="text-sm font-semibold" style="color: var(--text-secondary);">Total Permissions</dt>
                    <dd class="mt-1 text-xl font-bold tabular-nums">{{ number_format($rolePermissionOverview['total_permissions']) }}</dd>
                </div>
            </dl>

            <ul class="divide-y">
                @forelse ($rolePermissionOverview['roles'] as $entry)
                    <li class="account-detail-row flex items-center justify-between gap-3 py-3 text-sm">
                        <span class="min-w-0 break-words font-semibold">{{ $entry['name'] }}</span>
                        <span class="account-detail-tile shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold">{{ $entry['permissions_count'] }} {{ Str::plural('permission', $entry['permissions_count']) }}</span>
                    </li>
                @empty
                    <li class="py-3 text-sm" style="color: var(--text-secondary);">No roles have been configured.</li>
                @endforelse
            </ul>
        </x-card>
    </div>

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
        <x-card title="System Activity">
            @if (empty($systemActivity))
                <div class="account-dashboard-placeholder rounded-xl">
                    <x-empty-state title="No recent activity" description="No recent system activity recorded." />
                </div>
            @else
                <ol class="divide-y">
                    @foreach ($systemActivity as $activity)
                        @php
                            $activityIcon = match ($activity['type']) {
                                'auth' => 'heroicon-o-key',
                                'user_management' => 'heroicon-o-users',
                                'configuration' => 'heroicon-o-cog',
                                default => 'heroicon-o-lightning',
                            };
                        @endphp
                        <li class="account-detail-row flex items-start gap-3 py-3 first:pt-0 last:pb-0">
                            <span class="account-detail-tile grid h-10 w-10 shrink-0 place-items-center rounded-xl">
                                <x-dynamic-component :component="$activityIcon" class="h-5 w-5" aria-hidden="true" />
                            </span>
                            <div class="min-w-0">
                                <p class="break-words text-sm font-bold">{{ $activity['action'] }}</p>
                                <p class="mt-1 break-words text-sm" style="color: var(--text-secondary);">{{ $activity['description'] }}</p>
                                <p class="mt-1 break-words text-sm" style="color: var(--text-secondary);">{{ $activity['user'] }} · {{ $activity['time'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </x-card>

        <x-card title="Campus Resources">
            <div class="grid gap-3">
                <a href="{{ route('facilities.reservations.index') }}" class="account-shortcut flex min-h-[3rem] items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold">
                    <x-heroicon-o-calendar class="h-5 w-5 shrink-0" aria-hidden="true" />
                    <span class="flex-1">Facility reservations</span>
                    <x-heroicon-o-chevron-right class="h-4 w-4" aria-hidden="true" />
                </a>
                <a href="{{ route('resources.index') }}" class="account-shortcut flex min-h-[3rem] items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold">
                    <x-heroicon-o-cube class="h-5 w-5 shrink-0" aria-hidden="true" />
                    <span class="flex-1">School resources</span>
                    <x-heroicon-o-chevron-right class="h-4 w-4" aria-hidden="true" />
                </a>
            </div>
        </x-card>
    </div>
</div>