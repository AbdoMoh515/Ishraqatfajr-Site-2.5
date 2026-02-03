<?php

// app/Http/Controllers/CodeController.php
namespace App\Http\Controllers;

use App\Models\Code;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CodeController extends Controller
{
    // عرض جميع الأكواد
    public function index()
    {
        $codes = Code::all();
        return view('codes.index', compact('codes'));
    }

    // عرض نموذج لإنشاء أكواد جديدة
    public function create()
    {
        return view('codes.create');
    }

    // تخزين الأكواد بناءً على المدخلات
    public function store(Request $request)
    {
        // التحقق من البيانات المدخلة
        $request->validate([
            'course_id' => 'required|exists:courses,id', // التحقق من وجود الـ course_id
            'count' => 'required|integer|min:1', // العدد الذي سيتم استخدامه في الـ loop
        ]);

        // توليد الأكواد بناءً على العدد المدخل
        for ($i = 0; $i < $request->count; $i++) {
            Code::create([
                'course_id' => $request->course_id,
                'code' => Str::random(6), // توليد كود عشوائي من 6 خانات
            ]);
        }

        return redirect()->back()->with('success', 'تم إنشاء الأكواد بنجاح.');
    }

    // عرض تفاصيل كود محدد
    public function show(Code $code)
    {
        return view('codes.show', compact('code'));
    }

    // عرض نموذج لتعديل كود محدد
    public function edit(Code $code)
    {
        return view('codes.edit', compact('code'));
    }

    // تحديث كود محدد
    public function update(Request $request, Code $code)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'code' => 'required|string|max:255',
        ]);

        $code->update([
            'course_id' => $request->course_id,
            'code' => $request->code,
        ]);

        return redirect()->route('codes.index')->with('success', 'تم تحديث الكود بنجاح.');
    }

    // حذف كود محدد
    public function destroy(Code $code)
    {
        $code->delete();
        return redirect()->route('codes.index')->with('success', 'تم حذف الكود بنجاح.');
    }
}
