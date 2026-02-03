<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StudyYear;

class ProfileController extends Controller
{
    public function show()
    {
        $studyYears = StudyYear::all();
        
        // Define the list of governorates
        $governorates = [
            'القاهرة', 'الجيزة', 'الأسكندرية', 'الدقهلية', 'الشرقية', 'المنوفية', 'القليوبية', 'البحيرة',
            'الغربية', 'بور سعيد', 'دمياط', 'الإسماعيلية', 'السويس', 'كفر الشيخ', 'الفيوم', 'بني سويف',
            'المنيا', 'أسيوط', 'سوهاج', 'قنا', 'الأقصر', 'أسوان', 'البحر الأحمر', 'الوادي الجديد',
            'مطروح', 'شمال سيناء', 'جنوب سيناء'
        ];

        // Pass both study years and governorates to the view
        return view('profile', compact('studyYears', 'governorates'));
    }


   public function update(Request $request)
   {
       $user = Auth::user();

       $request->validate([
           'name' => 'required|string|max:255',
           'study_year_id' => 'required|exists:study_years,id',
           'governorate' => 'required|string|max:255', // Add validation for the governorate
           'password' => 'nullable|string|min:8', // Note: removed 'confirmed' unless you have a confirmation field
       ]);

       $user->name = $request->name;
       $user->study_year_id = $request->study_year_id;
       $user->governorate = $request->governorate; // Add this line to update the governorate

       if ($request->filled('password')) { // Use filled() to check for non-empty string
           $user->password = bcrypt($request->password);
       }

       $user->save();

       return redirect()->route('profile')->with('success', 'تم تحديث البيانات بنجاح');
   }
}
