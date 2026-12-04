<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Role & Permission Management</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage system roles and review their assigned permissions</p>
        </div>
    </x-slot>

    <!-- Role Overview -->
    <x-card class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Role Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($roles as $role)
                @php
                    $color = match($role->name) {
                        'user' => '#800000',
                        'school_officer' => '#800000',
                        'admin' => '#800000',
                        default => '#800000',
                    };
                @endphp
                <div 
                    class="p-4 rounded-lg border transition-all"
                    style="background: linear-gradient(135deg, {{ $color }} 0%, #5c0000 100%); border-color: rgba(255,255,255,0.2);"
                >
                    <h3 class="font-semibold text-white text-lg">{{ $role->display_name ?? ucfirst($role->name) }}</h3>
                    <p class="text-sm text-white/80 mt-1 line-clamp-2">{{ $roleDescriptions[$role->name] ?? '' }}</p>
                    <div class="mt-4 flex items-center justify-between">
                        <div class="text-center">
                            <span class="block text-2xl font-bold text-white">{{ $role->user_count ?? 0 }}</span>
                            <span class="text-xs text-white/70">user(s)</span>
                        </div>
                        <div class="text-center">
                            <span class="block text-2xl font-bold text-white">{{ $role->permissions->count() }}</span>
                            <span class="text-xs text-white/70">permission(s)</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-card>

    <!-- Permission Matrix -->
    <x-card>
        <div class="mb-4">
            <input 
                type="text" 
                id="permission-search"
                placeholder="Search permissions..." 
                class="w-full px-4 py-2 border rounded-lg dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                onkeyup="filterPermissions()"
            >
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-800 sticky top-0">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider sticky left-0 bg-gray-50 dark:bg-gray-800 z-10">Permission</th>
                        @foreach($roles as $role)
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                {{ $role->display_name ?? ucfirst($role->name) }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($allPermissions as $module => $permissions)
                        <!-- Module Header -->
                        <tr class="bg-gray-100 dark:bg-gray-800">
                            <td class="px-4 py-2 sticky left-0 bg-gray-100 dark:bg-gray-800 z-10">
                                <span class="font-semibold text-sm text-gray-900 dark:text-white">{{ ucfirst($module) }}</span>
                            </td>
                            @foreach($roles as $role)
                                <td class="px-4 py-2 text-center text-xs text-gray-500 dark:text-gray-400">
                                    {{ $permissions->count() }} permission(s)
                                </td>
                            @endforeach
                        </tr>
                        <!-- Permission Rows -->
                        @foreach($permissions as $permission)
                            <tr class="permission-row" data-name="{{ strtolower($permission->display_name ?? $permission->name) }}">
                                <td class="px-4 py-2 text-sm text-gray-900 dark:text-white sticky left-0 bg-white dark:bg-gray-900 z-10">
                                    {{ $permission->display_name ?? $permission->name }}
                                </td>
                                @foreach($roles as $role)
                                    <td class="px-4 py-2 text-center">
                                        @if($role->permissions->contains('id', $permission->id))
                                            <span class="inline-flex items-center justify-center w-5 h-5 rounded bg-green-500 text-white text-xs">✓</span>
                                        @else
                                            <span class="inline-flex items-center justify-center w-5 h-5 rounded bg-gray-300 text-gray-500 text-xs">—</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <script>
        function filterPermissions() {
            const searchInput = document.getElementById('permission-search');
            const searchTerm = searchInput.value.toLowerCase();
            const rows = document.querySelectorAll('.permission-row');
            
            rows.forEach(row => {
                const name = row.getAttribute('data-name');
                if (name.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</x-app-layout>
