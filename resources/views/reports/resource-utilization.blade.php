<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Resource Utilization Report</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Analyze available reports about the usage and availability of campus resources</p>
            </div>
            <form action="{{ route('reports.export-resources') }}" method="GET" class="flex gap-2">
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
        <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ownership</label>
                <select name="owner_type" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">All Owners</option>
                    <option value="school" {{ ($filters['owner_type'] ?? '') === 'school' ? 'selected' : '' }}>School-Owned</option>
                    <option value="user" {{ ($filters['owner_type'] ?? '') === 'user' ? 'selected' : '' }}>User-Owned</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                <select name="category" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">All Categories</option>
                    <option value="equipment" {{ ($filters['category'] ?? '') === 'equipment' ? 'selected' : '' }}>Equipment</option>
                    <option value="facility" {{ ($filters['category'] ?? '') === 'facility' ? 'selected' : '' }}>Facility</option>
                    <option value="material" {{ ($filters['category'] ?? '') === 'material' ? 'selected' : '' }}>Material</option>
                    <option value="tool" {{ ($filters['category'] ?? '') === 'tool' ? 'selected' : '' }}>Tool</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Availability</label>
                <select name="availability" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">All Status</option>
                    <option value="available" {{ ($filters['availability'] ?? '') === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="unavailable" {{ ($filters['availability'] ?? '') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>
            </div>
            <div class="md:col-span-4 flex justify-end gap-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Apply Filters</button>
                <a href="{{ route('reports.resource-utilization') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Clear</a>
            </div>
        </form>

        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Total Resources</p>
                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $data['total'] ?? 0 }}</p>
            </div>
            <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">School-Owned</p>
                <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $data['school_owned'] ?? 0 }}</p>
            </div>
            <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">User-Owned</p>
                <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $data['user_owned'] ?? 0 }}</p>
            </div>
            <div class="bg-teal-50 dark:bg-teal-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Available</p>
                <p class="text-2xl font-bold text-teal-600 dark:text-teal-400">{{ $data['available'] ?? 0 }}</p>
            </div>
            <div class="bg-red-50 dark:bg-red-900/20 p-4 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-400">Unavailable</p>
                <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $data['unavailable'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Resource Ownership Distribution</h3>
                <div class="h-64 flex items-center justify-center">
                    @php
                        $schoolPct = $data['total'] > 0 ? round(($data['school_owned'] / $data['total']) * 100) : 0;
                        $userPct = $data['total'] > 0 ? round(($data['user_owned'] / $data['total']) * 100) : 0;
                    @endphp
                    <div class="flex items-center gap-8">
                        <div class="relative w-40 h-40 rounded-full" style="background: conic-gradient(
                            #22c55e 0% {{ $schoolPct }}%,
                            #8b5cf6 {{ $schoolPct }}% 100%
                        );">
                            <div class="absolute inset-4 bg-white dark:bg-gray-800 rounded-full"></div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $schoolPct }}% School-Owned</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-purple-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $userPct }}% User-Owned</span>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
            <x-card>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Resource Availability</h3>
                <div class="h-64 flex items-center justify-center">
                    @php
                        $availablePct = $data['total'] > 0 ? round(($data['available'] / $data['total']) * 100) : 0;
                        $unavailablePct = $data['total'] > 0 ? round(($data['unavailable'] / $data['total']) * 100) : 0;
                    @endphp
                    <div class="flex items-center gap-8">
                        <div class="relative w-40 h-40 rounded-full" style="background: conic-gradient(
                            #14b8a6 0% {{ $availablePct }}%,
                            #ef4444 {{ $availablePct }}% 100%
                        );">
                            <div class="absolute inset-4 bg-white dark:bg-gray-800 rounded-full"></div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-teal-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $availablePct }}% Available</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                <span class="text-sm text-gray-900 dark:text-white">{{ $unavailablePct }}% Unavailable</span>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Data Table -->
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Resource Details</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Resource ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Resource Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Owner</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Availability</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Usage Count</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Last Used</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                    @if(isset($data['resources']) && count($data['resources']) > 0)
                        @foreach($data['resources'] as $resource)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $resource->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $resource->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ ucfirst($resource->category ?? 'N/A') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ $resource->owner_type === 'school' ? 'School' : ($resource->owner->name ?? 'User') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($resource->status === 'available' && $resource->available_quantity > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Available</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Unavailable</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $resource->borrowRequests()->count() ?? 0 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ $resource->borrowRequests()->latest()->first()?->created_at?->format('M j, Y') ?? 'Never' }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">No resource data found</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </x-card>
</x-app-layout>
