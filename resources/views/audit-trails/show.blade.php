<x-app-layout>
    <x-slot name="title">Audit Record Details</x-slot>
    <x-slot name="header">
        <a href="{{ route('audit-trails.index') }}" class="text-sm font-semibold underline underline-offset-4" style="color: var(--link-color);">Back to audit trails</a>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight">Audit Record Details</h1>
    </x-slot>

    <x-card title="Recorded change">
        <dl class="grid gap-5 sm:grid-cols-2">
            @foreach ([
                'Time' => $auditTrail->created_at?->format('M j, Y g:i A'),
                'User' => $auditTrail->user?->name,
                'Action' => ucfirst($auditTrail->action),
                'Table' => $auditTrail->table_name,
                'Record ID' => $auditTrail->record_id,
                'IP address' => $auditTrail->ip_address,
            ] as $label => $value)
                <div>
                    <dt class="text-sm font-semibold" style="color: var(--text-secondary);">{{ $label }}</dt>
                    <dd class="mt-1 break-words">{{ $value ?: 'Unavailable' }}</dd>
                </div>
            @endforeach
            <div class="sm:col-span-2">
                <dt class="text-sm font-semibold" style="color: var(--text-secondary);">Changed fields</dt>
                <dd class="mt-1 break-words">
                    @forelse (array_filter($auditTrail->changed_fields ?? [], 'is_string') as $field)
                        <span class="mb-1 mr-1 inline-block rounded-md px-2 py-1 font-mono text-sm" style="background: var(--input-bg);">{{ $field }}</span>
                    @empty
                        No field names recorded.
                    @endforelse
                </dd>
            </div>
        </dl>
    </x-card>
</x-app-layout>