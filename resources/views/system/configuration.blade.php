<x-app-layout>
    <x-slot name="title">System Configuration</x-slot>
    <x-slot name="header">
        <h1 class="text-3xl font-extrabold tracking-tight">System Configuration</h1>
        <p class="mt-2 text-sm" style="color: var(--text-secondary);">View the active settings for this CRRMS installation. These settings are managed by the deployment.</p>
    </x-slot>

    <x-card title="Application settings">
        <dl class="grid gap-5 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-semibold" style="color: var(--text-secondary);">Application name</dt>
                <dd class="mt-1 break-words">{{ $config['app_name'] }}</dd>
            </div>
            <div>
                <dt class="text-sm font-semibold" style="color: var(--text-secondary);">Application URL</dt>
                <dd class="mt-1 break-all">{{ $config['app_url'] }}</dd>
            </div>
            <div>
                <dt class="text-sm font-semibold" style="color: var(--text-secondary);">Time zone</dt>
                <dd class="mt-1">{{ config('app.timezone') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-semibold" style="color: var(--text-secondary);">Maintenance mode</dt>
                <dd class="mt-1">{{ $config['maintenance_mode'] ? 'Enabled' : 'Disabled' }}</dd>
            </div>
        </dl>
    </x-card>
</x-app-layout>