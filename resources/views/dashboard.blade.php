<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-base-content leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="stat bg-base-100 shadow-lg rounded-lg">
                    <div class="stat-figure text-primary">
                        {!! material_icon('people', 'text-3xl') !!}
                    </div>
                    <div class="stat-title">Total Users</div>
                    <div class="stat-value text-primary">{{ $totalUsers }}</div>
                    <div class="stat-desc">↗︎ Registered users</div>
                </div>

                <div class="stat bg-base-100 shadow-lg rounded-lg">
                    <div class="stat-figure text-secondary">
                        {!! material_icon('security', 'text-3xl') !!}
                    </div>
                    <div class="stat-title">Total Roles</div>
                    <div class="stat-value text-secondary">{{ $totalRoles }}</div>
                    <div class="stat-desc">↗︎ System roles</div>
                </div>

                <div class="stat bg-base-100 shadow-lg rounded-lg">
                    <div class="stat-figure text-accent">
                        {!! material_icon('lock', 'text-3xl') !!}
                    </div>
                    <div class="stat-title">Permissions</div>
                    <div class="stat-value text-accent">{{ $totalPermissions }}</div>
                    <div class="stat-desc">↗︎ System permissions</div>
                </div>
            </div>

            <!-- Welcome Card -->
            <div class="card bg-base-100 shadow-lg">
                <div class="card-body">
                    <div class="flex items-center space-x-4 mb-4">
                        {!! user_avatar(Auth::user(), 'lg') !!}
                        <div>
                            <h2 class="card-title">Welcome back, {{ Auth::user()->name }}!</h2>
                            <p>You are logged in to the Himpen Dashboard. Your role: 
                                {!! role_badge(Auth::user()->getRoleNames()->first() ?? 'No Role') !!}
                            </p>
                        </div>
                    </div>
                    <div class="card-actions justify-end">
                        @can('user-list')
                            <a href="{{ route('users.index') }}" class="btn btn-primary">Manage Users</a>
                        @endcan
                        @can('role-list')
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Manage Roles</a>
                        @endcan
                    </div>
                </div>
            </div>

            <!-- Recent Users Table -->
            @if($recentUsers->count() > 0)
            <div class="card bg-base-100 shadow-lg">
                <div class="card-body">
                    <h2 class="card-title">Recent Users</h2>
                    <div class="overflow-x-auto">
                        <table class="table table-zebra">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentUsers as $user)
                                <tr>
                                    <td>
                                        <div class="flex items-center space-x-3">
                                            {!! user_avatar($user, 'sm') !!}
                                            <div>
                                                <div class="font-bold">{{ $user->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        {!! role_badge($user->getRoleNames()->first() ?? 'No Role') !!}
                                    </td>
                                    <td>{{ $user->created_at->diffForHumans() }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
