@props(['resource' => null, 'borrowRequest' => null])

@if($resource)
<div class="rounded-xl border px-3 py-2" style="background: var(--card-bg); border-color: var(--card-border);">
    <div class="flex items-start gap-2.5">
        @if($resource->photos && !empty($resource->photos))
            <img src="{{ asset('storage/' . $resource->photos[0]) }}" alt="{{ $resource->name }}" class="h-10 w-10 shrink-0 rounded-lg object-cover">
        @elseif($resource->photo)
            <img src="{{ asset('storage/' . $resource->photo) }}" alt="{{ $resource->name }}" class="h-10 w-10 shrink-0 rounded-lg object-cover">
        @else
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg text-sm font-bold" style="background: var(--account-accent-surface); color: var(--account-accent-text);">
                {{ strtoupper(substr($resource->name, 0, 2)) }}
            </div>
        @endif
        
        <div class="min-w-0 flex-1">
            <h3 class="break-words text-sm font-semibold">{{ $resource->name }}</h3>
            <div class="mt-0.5 flex flex-wrap gap-x-3 gap-y-0.5 text-xs" style="color: var(--text-secondary);">
                @if($resource->category)
                    <p><span class="font-medium">Category:</span> {{ $resource->category }}</p>
                @endif
                <p><span class="font-medium">Condition:</span> {{ ucfirst($resource->condition) }}</p>
                @if($resource->owner)
                    <p><span class="font-medium">Owner:</span> {{ $resource->owner->name }}</p>
                @else
                    <p><span class="font-medium">Owner:</span> School</p>
                @endif
                <p><span class="font-medium">Available Quantity:</span> {{ $resource->available_quantity }}</p>
            </div>
            
            @if($borrowRequest)
                <div class="mt-1.5 border-t pt-1.5" style="border-color: var(--card-border);">
                    <p class="text-xs font-medium text-gray-700 dark:text-gray-300">Borrow Request Status</p>
                    <div class="flex items-center space-x-2 mt-1">
                        <x-status-badge :status="$borrowRequest->status" />
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Requested: {{ $borrowRequest->quantity }}
                        </span>
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        {{ $borrowRequest->start_date ? $borrowRequest->start_date->format('M d, Y') : 'N/A' }} - 
                        {{ $borrowRequest->end_date ? $borrowRequest->end_date->format('M d, Y') : 'N/A' }}
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    @if($borrowRequest)
        <div class="mt-1 flex justify-end">
            <a href="{{ route('resource-borrow-requests.show', $borrowRequest) }}" class="text-xs font-semibold underline underline-offset-2" style="color: var(--link-color);">
                View Request
            </a>
        </div>
    @endif
</div>
@endif
