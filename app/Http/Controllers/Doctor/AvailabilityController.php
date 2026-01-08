<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;

class AvailabilityController extends Controller
{
    public function index()
    {
        return view('doctor.availability.index');
    }
}