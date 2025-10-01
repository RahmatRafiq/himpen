<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalRoles = Role::count();
        $totalPermissions = Permission::count();
        
        // Get recent users
        $recentUsers = User::latest()->take(5)->get();
        
        return view('dashboard', compact('totalUsers', 'totalRoles', 'totalPermissions', 'recentUsers'));
    }
}
