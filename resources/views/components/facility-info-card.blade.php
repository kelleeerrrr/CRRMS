@props(['facility' => null, 'reservation' => null])

@if($facility)
<div class="rounded-xl border px-3 py-2" style="background: var(--card-bg); border-color: var(--card-border);">
    <div class="flex items-start gap-2.5">
        @if($facility->photos && !empty($facility->photos))
            <img src="{{ asset('storage/' . $facility->photos[0]) }}" alt="{{ $facility->name }}" class="h-10 w-10 shrink-0 rounded-lg object-cover">
        @else
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg text-sm font-bold" style="background: var(--account-accent-surface); color: var(--account-accent-text);">
                {{ strtoupper(substr($facility->name, 0, 2)) }}
            </div>
        @endif
        
        <div class="min-w-0 flex-1">
            <h3 class="break-words text-sm font-semibold">{{ $facility->name }}</h3>
            <div class="mt-0.5 flex flex-wrap gap-x-3 gap-y-0.5 text-xs" style="color: var(--text-secondary);">
                @if($facility->type)
                    <p><span class="font-medium">Type:</span> {{ ucfirst($facility->type) }}</p>
                @endif
                @if($facility->building)
                    <p><span class="font-medium">Building:</span> {{ $facility->building->name }}</p>
                @endif
                @if($facility->room)
                    <p><span class="font-medium">Room:</span> {{ $facility->room->name }}</p>
                @endif
                @if($facility->floor)
                    <p><span class="font-medium">Floor:</span> {{ $facility->floor->name }}</p>
                @endif
                @if($facility->capacity)
                    <p><span class="font-medium">Capacity:</span> {{ $facility->capacity }} people</p>
                @endif
            </div>
            
            @if($reservation)
                <div class="mt-1.5 border-t pt-1.5" style="border-color: var(--card-border);">
                    <p class="text-xs font-medium text-gray-700 dark:text-gray-300">Reservation Status</p>
                    <div class="flex items-center space-x-2 mt-1">
                        <x-status-badge :status="$reservation->status" />
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $reservation->start_date ? $reservation->start_date->format('M d, Y') : 'N/A' }} - 
                            {{ $reservation->end_date ? $reservation->end_date->format('M d, Y') : 'N/A' }}
                        </span>
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    @if($reservation)
        <div class="mt-1 flex justify-end">
            <a href="{{ route('facilities.reservations.show', $reservation) }}" class="text-xs font-semibold underline underline-offset-2" style="color: var(--link-color);">
                View Reservation
            </a>
        </div>
    @endif
</div>
@endif
