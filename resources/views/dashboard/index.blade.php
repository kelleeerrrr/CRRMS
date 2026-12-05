<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="account-dashboard space-y-6">
        <x-dashboard.banner :title="Str::title(str_replace('_', ' ', $role)) . ' Dashboard'">
            <x-slot name="description">
                Welcome back, {{ auth()->user()->name }}.
                @if ($role === 'super_admin')
                    Manage campus accounts and review system activity.
                @endif
            </x-slot>

            @if ($role === 'super_admin')
                <x-slot name="actions">
                    <a href="{{ route('users.index') }}" class="account-banner-tile inline-flex min-h-[2.75rem] items-center gap-2 rounded-xl px-4 text-sm font-bold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <x-heroicon-o-users class="h-5 w-5" aria-hidden="true" />
                        Manage users
                    </a>
                    <a href="{{ route('activity-logs.index') }}" class="inline-flex min-h-[2.75rem] items-center gap-2 rounded-xl border border-white/40 bg-white/10 px-4 text-sm font-semibold transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <x-heroicon-o-clipboard-document-list class="h-5 w-5" aria-hidden="true" />
                        Activity logs
                    </a>
                </x-slot>
            @endif
        </x-dashboard.banner>

        @switch($role)
            @case('super_admin')
                @include('dashboard.roles.super-admin')
                @break
            @case('admin')
                @include('dashboard.roles.admin')
                @break
            @case('school_officer')
                @include('dashboard.roles.school-officer')
                @break
            @default
                @include('dashboard.roles.student')
        @endswitch
    </div>
</x-app-layout>