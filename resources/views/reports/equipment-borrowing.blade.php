<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Equipment Borrowing Report</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">View borrowing records, equipment usage, and transaction summaries</p>
            </div>
            <form action="{{ route('reports.export-borrowing') }}" method="GET" class="flex gap-2">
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
                    <option value="in_use" {{ ($filters['status'] ?? '') === 'in_use' ? 'selected' : '' }}>In Use</option>
                    <option value="returned" {{ ($filters['status'] ?? '') === 'returned' ? 'selected' : '' }}>Returned</option>
                    <option value="rejected" {{ ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">User</label>
                <select name="user_id" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">All Users</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ ($filters['user_id'] ?? '') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Equipment Category</label>
                <select name="category" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">All Categories</option>
                    <option value="audio" {{ ($filters['category'] ?? '') === 'audio' ? 'selected' : '' }}>Audio</option>
                    <option value="visual" {{ ($filters['category'] ?? '') === 'visual' ? 'selected' : '' }}>Visual</option>
                    <option value="computing" {{ ($filters['category'] ?? '') === 'computing' ? 'selected' : '' }}>Computing</option>
                    <option value="laboratory" {{ ($filters['category'] ?? '') === 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                    <option value="sports" {{ ($filters['category'] ?? '') === 'sports' ? 'selected' : '' }}>Sports</option>
                </select>
            </div>
            <div class="md:col-span-5 flex justify-end gap-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Apply Filters</button>
                <a href="{{ route('reports.equipment-borrowing') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Clear</a>
            </div>
        </form>

        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-6">
            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Total Transactions</p>
                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $data['total'] ?? 0 }}</p>
            </div>
            <div class="bg-yellow-50 dark:bg-yellow-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Pending</p>
                <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $data['pending'] ?? 0 }}</p>
            </div>
            <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Approved</p>
                <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $data['approved'] ?? 0 }}</p>
            </div>
            <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">In Use</p>
                <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $data['in_use'] ?? 0 }}</p>
            </div>
            <div class="bg-teal-50 dark:bg-teal-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Returned</p>
                <p class="text-2xl font-bold text-teal-600 dark:text-teal-400">{{ $data['returned'] ?? 0 }}</p>
            </div>
            <div class="bg-red-50 dark:bg-red-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Overdue</p>
                <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $data['overdue'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Borrowing Status Distribution</h3>
                <div class="h-64 flex items-center justify-center">
                    @php
                        $pendingPct = $data['total'] > 0 ? round(($data['pending'] / $data['total']) * 100) : 0;
                        $approvedPct = $data['total'] > 0 ? round(($data['approved'] / $data['total']) * 100) : 0;
                        $inUsePct = $data['total'] > 0 ? round(($data['in_use'] / $data['total']) * 100) : 0;
                        $returnedPct = $data['total'] > 0 ? round(($data['returned'] / $data['total']) * 100) : 0;
                        $rejectedPct = $data['total'] > 0 ? round(($data['rejected'] / $data['total']) * 100) : 0;
                        
                        $pendingEnd = $pendingPct;
                        $approvedEnd = $pendingEnd + $approvedPct;
                        $inUseEnd = $approvedEnd + $inUsePct;
                        $returnedEnd = $inUseEnd + $returnedPct;
                    @endphp
                    <div class="flex items-center gap-8">
                        <div class="relative w-40 h-40 rounded-full" style="background: conic-gradient(
                            #eab308 0% {{ $pendingEnd }}%,
                            #22c55e {{ $pendingEnd }}% {{ $approvedEnd }}%,
                            #8b5cf6 {{ $approvedEnd }}% {{ $inUseEnd }}%,
                            #14b8a6 {{ $inUseEnd }}% {{ $returnedEnd }}%,
                            #ef4444 {{ $returnedEnd }}% 100%
                        );">
                            <div class="absolute inset-4 bg-white dark:bg-gray-800 rounded-full"></div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $pendingPct }}% Pending</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $approvedPct }}% Approved</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-purple-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $inUsePct }}% In Use</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-teal-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $returnedPct }}% Returned</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $rejectedPct }}% Rejected</span>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Most Borrowed Equipment</h3>
                <div class="space-y-3">
                    @php
                        $equipmentCounts = collect($data['requests'])->flatMap(fn($request) => $request->items)->groupBy('equipment.name')->map(fn($items) => $items->sum('quantity'))->sortDesc()->take(5);
                    @endphp
                    @if($equipmentCounts->count() > 0)
                        @foreach($equipmentCounts as $equipment => $count)
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-900 dark:text-white">{{ $equipment }}</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $equipmentCounts->sum() > 0 ? ($count / $equipmentCounts->sum()) * 100 : 0 }}%"></div>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Borrowing ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Borrower</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Equipment</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Borrow Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Expected Return</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actual Return</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                    @if(isset($data['requests']) && count($data['requests']) > 0)
                        @foreach($data['requests'] as $request)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $request->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $request->user->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                    @foreach($request->items as $item)
                                        {{ $item->equipment->name ?? 'N/A' }}<br>
                                    @endforeach
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    @foreach($request->items as $item)
                                        {{ $item->quantity }}<br>
                                    @endforeach
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $request->borrow_date?->format('M j, Y') ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $request->return_date?->format('M j, Y') ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $request->returned_at?->format('M j, Y') ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$request->status" />
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No borrowing requests found</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </x-card>
</x-app-layout>
