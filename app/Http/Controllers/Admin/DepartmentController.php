<?php

namespace App\Http\Controllers\Admin;

use App\Models\Department;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{
    // 1. عرض الصفحة وجلب الأقسام من الداتابيز
   public function index()
{
    // الخيار 1: استخدام العلاقة الجديدة (staffDoctors)
    $departments = Department::withCount(['staffDoctors'])->get();
    
    // أو الخيار 2: حساب يدوي
    $departments = Department::all()->map(function($dept) {
        $dept->doctors_count = \App\Models\User::where('role', 'doctor')
            ->whereHas('staffDetail', function($q) use ($dept) {
                $q->where('department_id', $dept->id);
            })->count();
        return $dept;
    });
    
    return view('admin.departments.index', compact('departments'));
}

    // 2. استقبال بيانات "مودال الإضافة" وحفظها
  public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|unique:departments,code',
        ]);

        Department::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'code'        => $request->code,
            'description' => $request->description,
            'is_active'   => $request->is_active,
            'created_by'  => Auth::id() ?? 1, // 2. استخدم Auth::id() بشكل صريح
        ]);

        return redirect()->back()->with('success', 'Department added successfully!');
    }
    // 3. استقبال بيانات "مودال التعديل" وتحديثها
    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);
      $department->update([
    'name' => $request->name,
    'slug' => Str::slug($request->name), // أضف هذا السطر
    'code' => $request->code,
    'description' => $request->description,
    'is_active' => 1,

]);

        return redirect()->back()->with('success', 'Department updated successfully!');
    }

    // 4. حذف القسم
   public function destroy($id)
{
    $department = Department::findOrFail($id);
    $department->delete();
    
    return redirect()->back()->with('success', 'Department deleted successfully!');
}
}