<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function systemSetup()
    {
        return view('admin.dashboard.system-setup');
    }

    public function systemSettings()
    {
        return view('admin.dashboard.system-settings');
    }

    public function departments()
    {
        return view('admin.dashboard.departments');
    }

    public function permissions()
    {
        return view('admin.dashboard.permissions');
    }
}

