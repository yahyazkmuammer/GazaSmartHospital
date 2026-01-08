<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AdminProfileController extends Controller
{
    /**
     * Show admin profile page
     */
    public function index()
    {
        return view('admin.admin-profile.admin-profile');
    }
}
