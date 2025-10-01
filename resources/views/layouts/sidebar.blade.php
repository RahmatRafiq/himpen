<div class="drawer-side">
    <label for="drawer-toggle" aria-label="close sidebar" class="drawer-overlay"></label>
    
    <aside class="min-h-full w-80 bg-base-100 border-r border-base-300">
        <!-- Sidebar Header -->
        <div class="flex items-center justify-center h-16 border-b border-base-300 bg-primary/5">
            <div class="flex items-center space-x-3 px-4">
                {!! user_avatar(Auth::user(), 'md') !!}
                <div class="flex flex-col">
                    <span class="font-semibold text-base-content">{{ Auth::user()->name }}</span>
                    {!! role_badge(Auth::user()->getRoleNames()->first() ?? 'No Role') !!}
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <div class="overflow-y-auto flex-1 px-4 py-6">
            <ul class="menu">
                <!-- Dashboard -->
                <li>
                    <a href="{{ route('dashboard') }}" 
                       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        {!! material_icon('dashboard', 'text-lg') !!}
                        Dashboard
                    </a>
                </li>

                <!-- User Management Section -->
                @canany(['user-list', 'role-list'])
                <li class="menu-title">
                    <span>User Management</span>
                </li>
                
                @can('user-list')
                <li>
                    <a href="{{ route('users.index') }}" 
                       class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                        {!! material_icon('people', 'text-lg') !!}
                        Users
                        <span class="badge badge-sm badge-outline">{{ \App\Models\User::count() }}</span>
                    </a>
                </li>
                @endcan

                @can('role-list')
                <li>
                    <a href="{{ route('roles.index') }}" 
                       class="{{ request()->routeIs('roles.*') ? 'active' : '' }}">
                        {!! material_icon('security', 'text-lg') !!}
                        Roles
                        <span class="badge badge-sm badge-outline">{{ \Spatie\Permission\Models\Role::count() }}</span>
                    </a>
                </li>
                @endcan

                @can('permission-list')
                <li>
                    <a href="{{ route('permissions.index') }}" 
                       class="{{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                        {!! material_icon('lock', 'text-lg') !!}
                        Permissions
                        <span class="badge badge-sm badge-outline">{{ \Spatie\Permission\Models\Permission::count() }}</span>
                    </a>
                </li>
                @endcan
                @endcanany

                <!-- System Section -->
                <li class="menu-title">
                    <span>System</span>
                </li>

                <li>
                    <a href="{{ route('profile.edit') }}" 
                       class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        {!! material_icon('person', 'text-lg') !!}
                        Profile Settings
                    </a>
                </li>

                <li>
                    <details>
                        <summary>
                            {!! material_icon('settings', 'text-lg') !!}
                            Settings
                        </summary>
                        <ul>
                            <li><a>General</a></li>
                            <li><a>Security</a></li>
                            <li><a>Notifications</a></li>
                        </ul>
                    </details>
                </li>
            </ul>
        </div>

        <!-- Sidebar Footer -->
        <div class="border-t border-base-300 p-4">
            <div class="flex items-center justify-between">
                <div class="text-xs text-base-content/60">
                    Laravel {{ app()->version() }}
                </div>
                <div class="text-xs text-base-content/60">
                    v1.0.0
                </div>
            </div>
        </div>
    </aside>
</div>