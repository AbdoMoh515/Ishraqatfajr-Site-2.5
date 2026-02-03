<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Faculty;
use App\Models\StudyYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'number'        => ['required', 'regex:/^01[0-9]{9}$/', 'unique:users,number'],
            'faculty_id'    => 'required|exists:faculties,id',
            'study_year_id' => 'required|exists:study_years,id',
            'governorate'   => 'required|string|max:255', // <-- ADD THIS VALIDATION RULE
            'password'      => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'number'        => $request->number,
            'faculty_id'    => $request->faculty_id,
            'study_year_id' => $request->study_year_id,
            'governorate'   => $request->governorate, // <-- ADD THIS TO SAVE THE DATA
            'password'      => Hash::make($request->password),
        ]);
        
        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->login)
                    ->orWhere('number', $request->login)
                    ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['login' => 'بيانات الدخول غير صحيحة.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function showRegistrationForm()
    {
        $faculties = Faculty::all();

        // ADD THE LIST OF GOVERNORATES
        $governorates = [
            'القاهرة', 'الجيزة', 'الأسكندرية', 'الدقهلية', 'الشرقية', 'المنوفية', 'القليوبية', 'البحيرة',
            'الغربية', 'بور سعيد', 'دمياط', 'الإسماعيلية', 'السويس', 'كفر الشيخ', 'الفيوم', 'بني سويف',
            'المنيا', 'أسيوط', 'سوهاج', 'قنا', 'الأقصر', 'أسوان', 'البحر الأحمر', 'الوادي الجديد',
            'مطروح', 'شمال سيناء', 'جنوب سيناء'
        ];
        
        // PASS THE NEW LIST TO THE VIEW
        return view('register', compact('faculties', 'governorates'));
    }
}

