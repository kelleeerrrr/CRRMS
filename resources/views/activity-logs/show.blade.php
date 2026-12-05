<x-app-layout>
    <x-slot name="title">Activity Log Details</x-slot>
    <x-slot name="header">
        <a href="{{ route('activity-logs.index') }}" class="text-sm font-semibold underline underline-offset-4" style="color: var(--link-color);">Back to activity logs</a>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight">Activity Log Details</h1>
    </x-slot>

    <x-card title="Activity record">
        <dl class="grid gap-5 sm:grid-cols-2">
            @foreach ([
                'Time' => $activityLog->created_at?->format('M j, Y g:i A'),
                'User' => $activityLog->user?->name,
                'Action' => $activityLog->action,
                'Module' => $activityLog->module,
                'IP address' => $activityLog->ip_address,
                'User agent' => $activityLog->user_agent,
            ] as $label => $value)
                <div>
                    <dt class="text-sm font-semibold" style="color: var(--text-secondary);">{{ $label }}</dt>
                    <dd class="mt-1 break-words">{{ $value ?: 'Unavailable' }}</dd>
                </div>
            @endforeach
            <div class="sm:col-span-2">
                <dt class="text-sm font-semibold" style="color: var(--text-secondary);">Description</dt>
                <dd class="mt-1 whitespace-pre-wrap break-words">{{ $activityLog->description ?: 'No description provided.' }}</dd>
            </div>
        </dl>
    </x-card>
</x-app-layout>