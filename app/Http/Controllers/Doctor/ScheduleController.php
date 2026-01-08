<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;

class ScheduleController extends Controller
{
    public function index()
    {
        return view('doctor.schedule.index');
    }
}