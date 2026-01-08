<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // 👈 مهم جدًا

class ProfileController extends Controller
{
public function index()
{
    $user = \App\Models\User::with('staffDetail')->findOrFail(Auth::id());
    return view('admin.profile.index', compact('user'));
}



 
public function update(Request $request)
{
    $request->validate([
        'first_name' => 'required',
        'last_name'  => 'required',
        'email'      => 'required|email',
        'phone'      => 'nullable',
        'dob'        => 'nullable|date',
        'bio'        => 'nullable',
    ]);

    // نجيب المستخدم مع staffDetail
    $user = \App\Models\User::with('staffDetail')->findOrFail(Auth::id());

    // تحديث جدول users
    $user->name  = $request->first_name . ' ' . $request->last_name;
    $user->email = $request->email;
    $user->save();

    // تحديث أو إنشاء staffDetail
    $user->staffDetail()->updateOrCreate(
        ['user_id' => $user->id],
        [
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'phone'      => $request->phone,
            'dob'        => $request->dob,
            'bio'        => $request->bio,
        ]
    );

    return back()->with('success', 'Profile updated');
}





}
