<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Facility Reservations Report</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Monitor facility reservation statistics and summaries</p>
            </div>
            <form action="{{ route('reports.export-reservations') }}" method="POST" class="flex gap-2">
                @csrf
                @foreach($filters as $key => $value)
                    @if($value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                    <x-heroicon-o-document-arrow-down class="w-5 h-5 mr-2" />
                    Export Excel
                </button>
            </form>
        </div>
    </x-slot>

    <x-card>
        <!-- Filters -->
        <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ ($filters['status'] ?? '') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="completed" {{ ($filters['status'] ?? '') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Facility</label>
                <select name="facility_id" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">All Facilities</option>
                    @foreach($facilities as $facility)
                        <option value="{{ $facility->id }}" {{ ($filters['facility_id'] ?? '') == $facility->id ? 'selected' : '' }}>{{ $facility->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Requester</label>
                <select name="user_id" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">All Requesters</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ ($filters['user_id'] ?? '') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-5 flex justify-end gap-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Apply Filters</button>
                <a href="{{ route('reports.facility-reservations') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Clear</a>
            </div>
        </form>

        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Total Reservations</p>
                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $data['total'] ?? 0 }}</p>
            </div>
            <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Approved</p>
                <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $data['approved'] ?? 0 }}</p>
            </div>
            <div class="bg-yellow-50 dark:bg-yellow-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Pending</p>
                <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $data['pending'] ?? 0 }}</p>
            </div>
            <div class="bg-red-50 dark:bg-red-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Rejected</p>
                <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $data['rejected'] ?? 0 }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Cancelled</p>
                <p class="text-2xl font-bold text-gray-600 dark:text-gray-400">{{ $data['cancelled'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Reservation Status Distribution</h3>
                <div class="h-64 flex items-center justify-center">
                    @php
                        $approvedPct = $data['total'] > 0 ? round(($data['approved'] / $data['total']) * 100) : 0;
                        $pendingPct = $data['total'] > 0 ? round(($data['pending'] / $data['total']) * 100) : 0;
                        $rejectedPct = $data['total'] > 0 ? round(($data['rejected'] / $data['total']) * 100) : 0;
                        $cancelledPct = $data['total'] > 0 ? round(($data['cancelled'] / $data['total']) * 100) : 0;
                        
                        $approvedEnd = $approvedPct;
                        $pendingEnd = $approvedEnd + $pendingPct;
                        $rejectedEnd = $pendingEnd + $rejectedPct;
                    @endphp
                    <div class="flex items-center gap-8">
                        <div class="relative w-40 h-40 rounded-full" style="background: conic-gradient(
                            #22c55e 0% {{ $approvedEnd }}%,
                            #eab308 {{ $approvedEnd }}% {{ $pendingEnd }}%,
                            #ef4444 {{ $pendingEnd }}% {{ $rejectedEnd }}%,
                            #6b7280 {{ $rejectedEnd }}% 100%
                        );">
                            <div class="absolute inset-4 bg-white dark:bg-gray-800 rounded-full"></div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $approvedPct }}% Approved</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $pendingPct }}% Pending</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $rejectedPct }}% Rejected</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-gray-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $cancelledPct }}% Cancelled</span>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Most Reserved Facilities</h3>
                <div class="space-y-3">
                    @php
                        $facilityCounts = collect($data['reservations'])->groupBy('facility.name')->map(fn($group) => $group->count())->sortDesc()->take(5);
                    @endphp
                    @if($facilityCounts->count() > 0)
                        @foreach($facilityCounts as $facility => $count)
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-900 dark:text-white">{{ $facility }}</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $data['total'] > 0 ? ($count / $data['total']) * 100 : 0 }}%"></div>
                                    </div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ $count }}</span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">No data available</p>
                    @endif
                </div>
            </x-card>
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Requester</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Facility</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Reservation Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Purpose</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                    @if(isset($data['reservations']) && count($data['reservations']) > 0)
                        @foreach($data['reservations'] as $reservation)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $reservation->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $reservation->user->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $reservation->facility->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $reservation->start_date?->format('M j, Y') ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $reservation->start_time?->format('g:i A') ?? 'N/A' }} - {{ $reservation->end_time?->format('g:i A') ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ $reservation->title ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$reservation->status" />
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No reservations found</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </x-card>
</x-app-layout>
