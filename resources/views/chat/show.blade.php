<x-app-layout :fill-height="true">
    <x-slot name="title">{{ $conversation->type === 'group' ? $conversation->name : ($conversation->participants->where('id', '!=', auth()->id())->first()?->name ?? 'Chat') }}</x-slot>

    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div class="flex min-w-0 items-center">
                @if($conversation->type === 'group')
                    <div class="h-10 w-10 shrink-0 rounded-full bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center text-white font-semibold mr-3">
                        👥
                    </div>
                @else
                    @php
                        $otherParticipant = $conversation->participants->where('id', '!=', auth()->id())->first();
                    @endphp
                    @if($otherParticipant && $otherParticipant->profile_photo_path)
                        <img src="{{ asset('storage/' . $otherParticipant->profile_photo_path) }}" alt="{{ $otherParticipant->name }}" class="w-10 h-10 rounded-full object-cover mr-3">
                    @elseif($otherParticipant)
                        <div class="h-10 w-10 shrink-0 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold mr-3">
                            {{ strtoupper(substr($otherParticipant->name, 0, 1)) }}
                        </div>
                    @endif
                @endif
                <div>
                    <h1 class="break-words text-lg font-bold text-gray-900 dark:text-white sm:text-2xl">
                        {{ $conversation->type === 'group' ? $conversation->name : ($otherParticipant?->name ?? 'Unknown') }}
                    </h1>
                    @if($conversation->type === 'group')
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $conversation->participants->count() }} members</p>
                    @endif
                </div>
            </div>
            <div class="flex shrink-0 items-center space-x-3">
                @if($conversation->type === 'group' && auth()->user()->can('update', $conversation))
                    <a href="{{ route('chat.edit', $conversation) }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        Edit
                    </a>
                @endif
                <a href="{{ route('chat.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    Back
                </a>
            </div>
        </div>
    </x-slot>

    <div class="flex min-h-0 flex-1 flex-col">
        <!-- Resource Information Card - Pinned at Top -->
        @if($conversation->resource_type && $conversation->resource)
            <div class="min-h-0 max-h-[35vh] overflow-y-auto overscroll-y-contain pb-2 supports-[height:100dvh]:max-h-[35dvh]">
                @if($conversation->resource_type === 'facility')
                    <x-facility-info-card :facility="$conversation->facility" :reservation="$conversation->facilityReservation" />
                @elseif($conversation->resource_type === 'equipment')
                    <x-equipment-info-card :equipment="$conversation->equipment" :borrowRequest="$conversation->equipmentBorrowRequest" />
                @elseif($conversation->resource_type === 'resource')
                    <x-resource-info-card :resource="$conversation->resource" :borrowRequest="$conversation->resourceBorrowRequest" />
                @endif
            </div>
        @endif

        <div id="chat-thread-scroll" role="region" aria-label="Conversation messages" tabindex="0"
            class="min-h-0 flex-1 overflow-y-auto overscroll-y-contain pb-4">
            <div id="messages-container" data-thread-url="{{ route('chat.show', $conversation) }}" class="space-y-4">
                @forelse($messages as $message)
                    @include('chat.message', ['message' => $message])
                @empty
                    <div data-empty-thread class="text-center text-gray-500 dark:text-gray-400">
                        <p>No messages yet. Start the conversation!</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="shrink-0 border-t border-gray-200 bg-gray-50 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-3 dark:border-gray-700 dark:bg-gray-900 sm:pb-4">
            <!-- Typing Indicator -->
            @if(count($typingUsers) > 0)
                <div class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                    @foreach($typingUsers as $user)
                        {{ $user->name }} is typing...
                    @endforeach
                </div>
            @endif

            <p id="message-send-status" class="sr-only" role="status"></p>
            <p id="message-send-error" class="mb-2 text-sm text-red-700 dark:text-red-300" role="alert" hidden></p>

            <!-- Message Input -->
            <form action="{{ route('chat.send-message', $conversation) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2 sm:gap-3" id="message-form" autocomplete="off">
                @csrf
                <div class="min-w-0 flex-1">
                    <input type="text" name="message" id="message-input" aria-label="Message" placeholder="Type a message..." class="h-11 w-full rounded-xl border px-4 text-sm focus:ring-2" style="background: var(--input-bg); color: var(--text-primary); border-color: var(--input-border); --tw-ring-color: var(--input-focus-ring);" required autocomplete="off">
                </div>
                <label class="grid h-11 w-11 shrink-0 cursor-pointer place-items-center rounded-xl border transition-colors hover:bg-gray-100 focus-within:ring-2 dark:hover:bg-gray-800" style="color: var(--text-secondary); border-color: var(--input-border); --tw-ring-color: var(--input-focus-ring);">
                    <input type="file" name="file" class="sr-only" id="file-input" aria-label="Attach file">
                    <x-heroicon-o-paperclip class="h-5 w-5" aria-hidden="true" />
                </label>
                <x-primary-button aria-label="Send message" class="h-11 min-w-[2.75rem] shrink-0 gap-2">
                    <x-heroicon-o-arrow-up data-send-icon class="h-5 w-5" aria-hidden="true" />
                    <span data-send-spinner class="hidden h-5 w-5 rounded-full border-2 border-current border-t-transparent motion-safe:animate-spin" aria-hidden="true"></span>
                    <span data-send-label class="hidden sm:inline">Send</span>
                </x-primary-button>
            </form>
        </div>
    </div>

</x-app-layout>
