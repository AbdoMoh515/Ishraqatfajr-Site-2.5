<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Faculty;
use App\Models\StudyYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a paginated and filterable list of all users.
     */
    public function index(Request $request)
    {
        // --- 1. CORE USER QUERY ---
        $query = User::query()->with(['faculty', 'studyYear']);

        // --- 2. SEARCH & FILTERING ---
        $query->when($request->filled('search'), function ($q) use ($request) {
            $searchTerm = '%' . $request->search . '%';
            $q->where(function ($subQuery) use ($searchTerm) {
                $subQuery->where('name', 'like', $searchTerm)
                         ->orWhere('email', 'like', 'searchTerm')
                         ->orWhere('number', 'like', $searchTerm);
            });
        });

        $query->when($request->filled('faculty_id'), function ($q) use ($request) {
            $q->where('faculty_id', $request->faculty_id);
        });

        $query->when($request->filled('study_year_id'), function ($q) use ($request) {
            $q->where('study_year_id', $request->study_year_id);
        });

        $query->when($request->filled('governorate'), function ($q) use ($request) {
            $q->where('governorate', $request->governorate);
        });

        // --- 3. SORTING ---
        $sortColumn = $request->query('sort', 'id');
        $sortDirection = $request->query('direction', 'desc');
        if (in_array($sortColumn, ['id', 'name', 'email', 'created_at'])) {
            $query->orderBy($sortColumn, $sortDirection);
        }

        // --- 4. PAGINATION ---
        $allUsers = $query->paginate(20)->withQueryString();

        // --- 5. DATA FOR FILTERS & STATISTICS ---
        $faculties = Faculty::orderBy('name')->get();
        $studyYears = StudyYear::orderBy('name')->get();
        $governorates = config('governorates.egypt', []);

        // --- 6. STATISTICS ---
        $stats = $this->getDashboardStatistics();

        // --- 7. PASS DATA TO THE VIEW ---
        return view('student', [
            'allUsers' => $allUsers,
            'faculties' => $faculties,
            'studyYears' => $studyYears,
            'governorates' => $governorates,
            'totalStudents' => $stats['totalStudents'],
            'totalDoctors' => $stats['totalDoctors'],
            'studentsPerStudyYear' => $stats['studentsPerStudyYear'],
        ]);
    }

    /**
     * Show the form for editing a user.
     */
    public function edit(User $user)
    {
        $faculties = Faculty::orderBy('name')->get();
        $studyYears = StudyYear::orderBy('name')->get();
        $governorates = config('governorates.egypt', []);

        return view('students_edit', [
            'user' => $user,
            'faculties' => $faculties,
            'studyYears' => $studyYears,
            'governorates' => $governorates,
        ]);
    }

    /**
     * Update the specified user in storage.
     * CORRECTED: Now validates and saves all fields from the form.
     */
    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'number' => 'required|string|max:20', // Added validation for phone number
            'type' => 'required|in:user,admin,owner', // Correctly validates the 'type' field
            'faculty_id' => 'required|exists:faculties,id',
            'study_year_id' => 'required|exists:study_years,id',
            'governorate' => 'required|string|max:255',
        ]);

        // Use a single update call which is cleaner and respects the $guarded property
        $user->update($validatedData);

        return redirect()->route('students.index')->with('success', 'تم تحديث بيانات المستخدم بنجاح.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        try {
            $user->delete();
            return response()->json(['success' => true, 'message' => 'تم حذف المستخدم بنجاح.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'حدث خطأ أثناء الحذف.'], 500);
        }
    }

    /**
     * A private helper method to calculate all statistics.
     */
    private function getDashboardStatistics(): array
    {
        $doctorStudyYearId = 15;

        $totalDoctors = User::where('study_year_id', $doctorStudyYearId)->count();
        $totalStudents = User::where('study_year_id', '!=', $doctorStudyYearId)->count();

        $studentsPerStudyYear = User::where('study_year_id', '!=', $doctorStudyYearId)
            ->join('study_years', 'users.study_year_id', '=', 'study_years.id')
            ->select('study_years.name', DB::raw('count(*) as count'))
            ->groupBy('study_years.name')
            ->get()->toArray();

        return compact('totalDoctors', 'totalStudents', 'studentsPerStudyYear');
    }
}
