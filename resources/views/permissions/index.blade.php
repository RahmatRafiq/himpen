<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-base-content leading-tight">
                {{ __('Permission Management') }}
            </h2>
            @can('permission-create')
            <a href="{{ route('permissions.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Permission
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Success/Error Messages -->
            @if(session('success'))
            <div class="alert alert-success mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="stat bg-base-100 shadow-lg rounded-lg">
                    <div class="stat-title">Total Permissions</div>
                    <div class="stat-value text-primary">{{ $permissions->total() }}</div>
                    <div class="stat-desc">System permissions</div>
                </div>
                <div class="stat bg-base-100 shadow-lg rounded-lg">
                    <div class="stat-title">User Permissions</div>
                    <div class="stat-value text-success">{{ $permissions->where('name', 'like', 'user-%')->count() }}</div>
                    <div class="stat-desc">User management</div>
                </div>
                <div class="stat bg-base-100 shadow-lg rounded-lg">
                    <div class="stat-title">Role Permissions</div>
                    <div class="stat-value text-warning">{{ $permissions->where('name', 'like', 'role-%')->count() }}</div>
                    <div class="stat-desc">Role management</div>
                </div>
                <div class="stat bg-base-100 shadow-lg rounded-lg">
                    <div class="stat-title">System Permissions</div>
                    <div class="stat-value text-info">{{ $permissions->whereIn('name', ['dashboard-access', 'admin-access'])->count() }}</div>
                    <div class="stat-desc">System access</div>
                </div>
            </div>

            <!-- Permissions Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $groupedPermissions = $permissions->groupBy(function($permission) {
                        return explode('-', $permission->name)[0];
                    });
                @endphp
                
                @foreach($groupedPermissions as $group => $groupPermissions)
                <div class="card bg-base-100 shadow-lg">
                    <div class="card-body">
                        <h2 class="card-title capitalize">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                @if($group === 'user')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                @elseif($group === 'role')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                @endif
                            </svg>
                            {{ $group }} Management
                            <div class="badge badge-outline">{{ $groupPermissions->count() }}</div>
                        </h2>
                        
                        <div class="space-y-3">
                            @foreach($groupPermissions as $permission)
                            <div class="flex items-center justify-between p-3 bg-base-200 rounded-lg">
                                <div class="flex-1">
                                    <div class="font-medium">{{ ucfirst(str_replace('-', ' ', $permission->name)) }}</div>
                                    <div class="text-sm opacity-70">
                                        Used in {{ $permission->roles->count() }} role(s)
                                    </div>
                                </div>
                                <div class="flex space-x-1 items-center">
                                    @foreach($permission->roles->take(3) as $role)
                                        <div class="badge badge-sm badge-outline">{{ $role->name }}</div>
                                    @endforeach
                                    @if($permission->roles->count() > 3)
                                        <div class="badge badge-sm badge-info">+{{ $permission->roles->count() - 3 }}</div>
                                    @endif
                                    @can('permission-edit')
                                    <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-xs btn-ghost" title="Edit Permission">
                                        {!! material_icon('edit', 'text-lg') !!}
                                    </a>
                                    @endcan
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($permissions->hasPages())
            <div class="flex justify-center mt-8">
                {{ $permissions->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>