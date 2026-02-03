<?php

namespace App\Http\Controllers;

use App\Models\DashboardBanner;
use App\Models\Faculty;
use App\Models\StudyYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // لتسجيل الأخطاء
use Illuminate\Support\Facades\File; // لاستخدام وظائف الملفات مثل file_exists و unlink

class DashboardBannerController extends Controller
{
    /**
     * Display a listing of the banners.
     */
    public function index()
    {
        $banners = DashboardBanner::with(['faculty', 'studyYear'])->latest()->get();
        return view('dashboard_banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new banner.
     */
    public function create()
    {
        $faculties = Faculty::all();
        $studyYears = StudyYear::all();
        return view('dashboard_banners.create', compact('faculties', 'studyYears'));
    }

    /**
     * Store a newly created banner in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'faculty_id' => 'nullable|exists:faculties,id',
            'study_year_id' => 'nullable|exists:study_years,id',
            'is_default' => 'boolean',
        ]);

        try {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imageFile = $request->file('image');
                $fileName = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $imageFile->move(public_path('courses'), $fileName);
                $imagePath = $fileName;
            }

            if ($request->boolean('is_default')) {
                DashboardBanner::where('is_default', true)->update(['is_default' => false]);
            }

            DashboardBanner::create([
                'image_path' => $imagePath,
                'title' => $request->title,
                'description' => $request->description,
                'faculty_id' => $request->faculty_id,
                'study_year_id' => $request->study_year_id,
                'is_default' => $request->boolean('is_default'),
            ]);

            return redirect()->route('owner.dashboard_banners.index')->with('success', 'تم إضافة البانر بنجاح.');

        } catch (\Exception $e) {
            Log::error('Dashboard banner store failed: ' . $e->getMessage());
            if ($imagePath && file_exists(public_path('courses/' . $imagePath))) {
                unlink(public_path('courses/' . $imagePath));
            }
            return redirect()->back()->with('error', 'فشل في إضافة البانر. الرجاء المحاولة مرة أخرى.');
        }
    }

    /**
     * Show the form for editing the specified banner.
     */
    public function edit(DashboardBanner $banner) // <--- تم تعديل اسم المتغير
    {
        $faculties = Faculty::all();
        $studyYears = StudyYear::all();
        return view('dashboard_banners.edit', [
            'dashboardBanner' => $banner,
            'faculties' => $faculties,
            'studyYears' => $studyYears
        ]);
    }

    /**
     * Update the specified banner in storage.
     */
    public function update(Request $request, DashboardBanner $banner) // <--- تم تعديل اسم المتغير
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'faculty_id' => 'nullable|exists:faculties,id',
            'study_year_id' => 'nullable|exists:study_years,id',
            'is_default' => 'boolean',
        ]);

        try {
            $data = $request->only(['title', 'description', 'faculty_id', 'study_year_id']);
            $data['is_default'] = $request->boolean('is_default');

            if ($request->hasFile('image')) {
                if ($banner->image_path && file_exists(public_path('courses/' . $banner->image_path))) {
                    unlink(public_path('courses/' . $banner->image_path));
                }
                $imageFile = $request->file('image');
                $fileName = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $imageFile->move(public_path('courses'), $fileName);
                $data['image_path'] = $fileName;
            }

            if ($request->boolean('is_default')) {
                DashboardBanner::where('is_default', true)->where('id', '!=', $banner->id)->update(['is_default' => false]);
            }

            $banner->update($data);

            return redirect()->route('owner.dashboard_banners.index')->with('success', 'تم تحديث البانر بنجاح.');

        } catch (\Exception $e) {
            Log::error('Dashboard banner update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'فشل في تحديث البانر. الرجاء المحاولة مرة أخرى.');
        }
    }

    /**
     * Remove the specified banner from storage.
     */
    public function destroy(DashboardBanner $banner) // <--- تم تعديل اسم المتغير
    {
        try {
            if ($banner->image_path && file_exists(public_path('courses/' . $banner->image_path))) {
                unlink(public_path('courses/' . $banner->image_path));
            }
            $banner->delete();

            return response()->json(['success' => true, 'message' => 'تم حذف البانر بنجاح.']);
        } catch (\Exception $e) {
            Log::error('Dashboard banner deletion failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'فشل في حذف البانر. الرجاء المحاولة مرة أخرى.'], 500);
        }
    }
}
