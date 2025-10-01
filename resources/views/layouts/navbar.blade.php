<div class="navbar bg-base-100 shadow-sm border-b border-base-300">
    <div class="flex-none lg:hidden">
        <!-- Mobile menu button -->
        <label for="drawer-toggle" class="btn btn-square btn-ghost">
            {!! material_icon('menu', 'text-xl') !!}
        </label>
    </div>
    
    <div class="flex-1">
        <a href="{{ route('dashboard') }}" class="btn btn-ghost text-xl">
            {!! material_icon('bolt', 'text-2xl mr-2') !!}
            {{ config('app.name', 'Himpen') }}
        </a>
    </div>
    
    <div class="flex-none gap-2">
        <!-- Theme Controller -->
        <label class="swap swap-rotate">
            <input type="checkbox" id="theme-controller" class="theme-controller hidden" />
            <!-- Sun icon -->
            {!! material_icon('wb_sunny', 'swap-off text-2xl') !!}
            <!-- Moon icon -->
            {!! material_icon('dark_mode', 'swap-on text-2xl') !!}
        </label>

        <!-- Notifications -->
        <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle">
                <div class="indicator">
                    {!! material_icon('notifications', 'text-xl') !!}
                    <span class="badge badge-xs badge-primary indicator-item"></span>
                </div>
            </div>
            <div tabindex="0" class="mt-3 z-[1] card card-compact dropdown-content w-52 bg-base-100 shadow">
                <div class="card-body">
                    <span class="font-bold text-lg">Notifications</span>
                    <span class="text-info">No new notifications</span>
                </div>
            </div>
        </div>

        <!-- User menu -->
        <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle">
                {!! user_avatar(Auth::user(), 'md') !!}
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-base-100 rounded-box w-52">
                <li class="menu-title">
                    <span>{{ Auth::user()->name }}</span>
                </li>
                <li>
                    <a href="{{ route('profile.edit') }}" class="justify-between">
                        {!! material_icon('person', 'text-lg mr-2') !!} Profile
                        <span class="badge badge-sm">Settings</span>
                    </a>
                </li>
                <li><a>{!! material_icon('manage_accounts', 'text-lg mr-2') !!} Account Settings</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left">{!! material_icon('logout', 'text-lg mr-2') !!} Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>