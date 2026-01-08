<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class StaffManagementController extends Controller
{
    /**
     * Staff Management main page
     * staff-management.blade.php
     */
    public function index()
    {
        return view('admin.staff-management.staff-management');
    }

    /**
     * Add Staff page
     * add-staff.blade.php
     */
    public function create()
    {
        return view('admin.staff-management.add-staff');
    }
}
