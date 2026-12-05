@php($messageSender = $sender ?? $message->sender)
@if($message->type === 'system')
    <div data-message-id="{{ $message->id }}" data-message-time="{{ $message->created_at?->valueOf() }}" class="flex justify-center">
        <span class="px-3 py-1 text-xs text-gray-500 bg-gray-100 dark:bg-gray-700 rounded-full">
            {{ $message->content }}
        </span>
    </div>
@else
    <div data-message-id="{{ $message->id }}" data-message-time="{{ $message->created_at?->valueOf() }}" class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
        <div class="min-w-0 max-w-full sm:max-w-md">
            <div class="flex items-end {{ $message->sender_id === auth()->id() ? 'flex-row-reverse' : 'flex-row' }}">
                @if($messageSender?->profile_photo_path)
                    <img src="{{ asset('storage/' . $messageSender?->profile_photo_path) }}" alt="{{ ($messageSender?->name ?? 'Unknown sender') }}" class="w-8 h-8 rounded-full object-cover {{ $message->sender_id === auth()->id() ? 'ml-2' : 'mr-2' }}">
                @else
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm {{ $message->sender_id === auth()->id() ? 'ml-2' : 'mr-2' }}">
                        {{ strtoupper(substr(($messageSender?->name ?? 'Unknown sender'), 0, 1)) }}
                    </div>
                @endif
                <div class="{{ $message->sender_id === auth()->id() ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white' }} min-w-0 break-words rounded-lg px-4 py-2">
                    @if($message->type === 'file' && $message->file_path)
                        <div class="flex items-center space-x-2">
                            📎
                            <a href="{{ asset('storage/' . $message->file_path) }}" target="_blank" class="underline">
                                {{ $message->file_name }}
                            </a>
                        </div>
                    @else
                        <p class="text-sm">{{ $message->content }}</p>
                    @endif
                    <p class="text-xs {{ $message->sender_id === auth()->id() ? 'text-blue-200' : 'text-gray-500' }} mt-1">
                        {{ $message->created_at->format('H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
@endif
