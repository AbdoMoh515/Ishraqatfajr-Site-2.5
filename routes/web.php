<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

use App\Http\Controllers\{
    AnswerController,
    AudioController,
    AuthController,
    CodeController,
    ContactController,
    CourseController,
    CourseDataController,
    DashboardController,
    ExamController,
    FacultyController,
    FileController,
    ModuleController,
    PasswordResetController,
    ProfileController,
    RevisionVideoController,
    StudyYearController,
    SupportersController,
    SupporterController,
    UserCourseController,
    VideoController,
    LessonController,
    ForeignLinkController,
    HomeController,
    StudentController,
    DashboardBannerController,
    AdminTestBankController,
    StudentTestBankController,
};

use App\Models\{Module, Exam, StudyYear};

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/public-supporters', [SupportersController::class, 'index'])->name('supporters.public');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

/*
|--------------------------------------------------------------------------
| Authentication & Email Verification
|--------------------------------------------------------------------------
*/

Route::get('login', fn() => view('login'))->name('login.get');
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register.get');
Route::post('register', [AuthController::class, 'register'])->name('register');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', fn() => view('auth.forgot-password'))->middleware('guest')->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', fn($token) => view('auth.reset-password', ['token' => $token, 'email' => request()->email]))->middleware('guest')->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

Route::get('/email/verify', fn() => view('auth.verify-email'))->middleware('auth')->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    // Redirects to the route named 'dashboard' which is defined below
    return redirect()->route('dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'تم إرسال رابط التحقق إلى بريدك الإلكتروني.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

/*
|--------------------------------------------------------------------------
| Public Courses
|--------------------------------------------------------------------------
*/

Route::get('/public-courses', [CourseController::class, 'index'])->name('public.courses');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| API Endpoints (AJAX) - Using your original structure
|--------------------------------------------------------------------------
*/

Route::get('/faculty/{id}/study-years', [StudyYearController::class, 'getByFaculty']);
Route::get('/api/faculties/{faculty}/study-years', fn($facultyId) => \App\Models\StudyYear::where('faculty_id', $facultyId)->get());
Route::get('/api/study-years/{studyYear}/courses', fn($studyYearId) => \App\Models\Course::where('study_year_id', $studyYearId)->get());
Route::get('dashboard/ajax/lessons/{courseId}', [FileController::class, 'getLessonsByCourse'])->name('ajax.lessons.byCourse');
Route::get('dashboard/ajax/modules/{lessonId}', [FileController::class, 'getModulesByLesson'])->name('ajax.modules.byLesson');
Route::get('dashboard/ajax/files/{moduleId}', [FileController::class, 'getFilesByModule'])->name('ajax.files.byModule');
Route::get('dashboard/ajax/modules-for-edit/{lessonId}', [FileController::class, 'getModulesByLessonForEdit'])->name('ajax.modules.byLessonForFileEdit');
Route::get('dashboard/ajax/videos/{moduleId}', [VideoController::class, 'getVideosByModule'])->name('ajax.videos.byModule');
Route::get('dashboard/ajax/modules-for-video-edit/{lessonId}', [VideoController::class, 'getModulesByLessonForEdit'])->name('ajax.modules.byVideoLessonForEdit');
Route::get('dashboard/ajax/audios/{moduleId}', [AudioController::class, 'getAudiosByModule'])->name('ajax.audios.byModule');
Route::get('dashboard/ajax/modules-for-audio-edit/{lessonId}', [AudioController::class, 'getModulesByLessonForEdit'])->name('ajax.modules.byAudioLessonForEdit');
Route::get('dashboard/ajax/lessons-by-course/{courseId}', [LessonController::class, 'getLessonsByCourse'])->name('ajax.lessons.byCourseForEdit');
Route::get('dashboard/ajax/modules-by-lesson/{lessonId}', [ModuleController::class, 'getModulesByLesson'])->name('ajax.modules.byLessonForEdit');
Route::get('dashboard/ajax/exams/{moduleId}', [ExamController::class, 'getExamsByModule'])->name('ajax.exams.byModule');
Route::get('dashboard/ajax/questions/{examId}', [ExamController::class, 'getQuestionsByExam'])->name('ajax.questions.byExam');
Route::get('/ajax/foreign-links/lessons/{courseId}', [ForeignLinkController::class, 'getLessonsByCourse'])->name('ajax.foreign-links.lessons');
Route::get('/ajax/foreign-links/modules/{lessonId}', [ForeignLinkController::class, 'getModulesByLesson'])->name('ajax.foreign-links.modules');
Route::get('/api/check-auth', function () {return response()->json(['authenticated' => Auth::check()]);});


Route::prefix('student/test-bank')
    ->middleware(['auth', 'verified'])
    ->name('student.test_bank.') // <--- THIS LINE WAS MISSING!
    ->group(function () {
        
        // 1. The Setup Page
        Route::get('/', [StudentTestBankController::class, 'index'])->name('index');
        
        // 2. AJAX Routes for Dropdowns
        Route::get('/ajax/faculties', [StudentTestBankController::class, 'getFaculties'])->name('ajax.faculties');
        Route::get('/ajax/study-years/{facultyId}', [StudentTestBankController::class, 'getStudyYears'])->name('ajax.study_years');
        Route::get('/ajax/courses/{studyYearId}', [StudentTestBankController::class, 'getCourses'])->name('ajax.courses');
        Route::get('/ajax/subjects/{courseId}', [StudentTestBankController::class, 'getSubjects'])->name('ajax.subjects');

        // 3. Generate Quiz (The engine)
        Route::post('/start', [StudentTestBankController::class, 'generateQuiz'])->name('start');
    });
/*
|--------------------------------------------------------------------------
| Dashboard (for Authenticated & Verified Users)
|--------------------------------------------------------------------------
*/

// Using your original group definition without the .name() prefixing
Route::prefix('dashboard')->middleware(['auth', 'verified'])->group(function () {

    // Restored the original 'dashboard' name
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Restored the original 'course.show' name, which fixes the error
    Route::get('/courses/{id}', [CourseController::class, 'single'])->name('course.show');
    Route::get('/course/{id}/{model_name}/{data}', [CourseDataController::class, 'single'])->name('course.single');
    Route::post('/exams/{examId}/submit', [AnswerController::class, 'submitAnswers'])->name('exams.submit-answers')->middleware('auth');
    Route::get('file/{id}/download', [FileController::class, 'download'])->name('file.download');


    /*
    |--------------------------------------------------------------------------
    | Owner Routes
    |--------------------------------------------------------------------------
    */   
    Route::middleware(['owner'])->group(function () {
        // Definitions are from your original file
        Route::post('/courses/store', [CourseController::class, 'store'])->name('admin.courses.store');
        Route::delete('/courses/{id}/delete', [CourseController::class, 'destroy'])->name('admin.courses.destroy');
        Route::get('/courses', [CourseController::class, 'all'])->name('courses.all');

        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/students/{user}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{user}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{user}', [StudentController::class, 'destroy'])->name('students.destroy');

        Route::get('/supporters', [SupporterController::class, 'index'])->name('dashboard.supporters');
        Route::post('/supporters', [SupporterController::class, 'store'])->name('supporters.store');
        Route::get('/supporters/{supporter}/edit', [SupporterController::class, 'edit'])->name('supporters.edit');
        Route::put('/supporters/{supporter}', [SupporterController::class, 'update'])->name('supporters.update');       
        Route::delete('/supporters/{id}', [SupporterController::class, 'destroy'])->name('supporters.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->group(function () {
        
        Route::resource('banners', DashboardBannerController::class)
            ->except(['show'])
            ->names([
                'index' => 'owner.dashboard_banners.index',
                'create' => 'owner.dashboard_banners.create',
                'store' => 'owner.dashboard_banners.store',
                'edit' => 'owner.dashboard_banners.edit',
                'update' => 'owner.dashboard_banners.update',
                'destroy' => 'owner.dashboard_banners.destroy',
            ]);
            
        // Restored your original manual route definitions
        Route::get('/modules', [ModuleController::class, 'index'])->name('modules.index');
        Route::post('/modules', [ModuleController::class, 'store'])->name('modules.store');
        Route::get('/modules/{id}/edit', [ModuleController::class, 'edit'])->name('modules.edit');
        Route::put('/modules/{id}', [ModuleController::class, 'update'])->name('modules.update');
        Route::delete('/modules/{id}', [ModuleController::class, 'destroy'])->name('modules.destroy');

        Route::get('/lessons', [LessonController::class, 'index'])->name('lesson.index');
        Route::post('/lessons', [LessonController::class, 'store'])->name('lesson.store');
        Route::get('/lessons/{id}/edit', [LessonController::class, 'edit'])->name('lesson.edit');
        Route::put('/lessons/{id}', [LessonController::class, 'update'])->name('lesson.update');
        Route::delete('/lessons/{id}', [LessonController::class, 'destroy'])->name('lesson.destroy');

        Route::get('/audio', fn() => view('audio'))->name('audio.index');
        Route::post('/audio', [AudioController::class, 'store'])->name('audio.store');
        Route::get('/audio/{id}/edit', [AudioController::class, 'edit'])->name('audio.edit');
        Route::put('/audio/{id}', [AudioController::class, 'update'])->name('audio.update');
        Route::delete('/audio/{id}', [AudioController::class, 'destroy'])->name('audio.destroy');

        Route::get('/video', fn() => view('video'))->name('video.index');
        Route::post('/video', [VideoController::class, 'store'])->name('video.store');
        Route::get('/video/{id}/edit', [VideoController::class, 'edit'])->name('video.edit');
        Route::put('/video/{id}', [VideoController::class, 'update'])->name('video.update');
        Route::delete('/video/{id}', [VideoController::class, 'destroy'])->name('video.destroy');

        Route::get('file', [FileController::class, 'index'])->name('file.index');
        Route::post('file', [FileController::class, 'store'])->name('file.store');
        Route::get('file/{id}/edit', [FileController::class, 'edit'])->name('file.edit');
        Route::put('file/{id}', [FileController::class, 'update'])->name('file.update');
        Route::delete('file/{id}', [FileController::class, 'destroy'])->name('file.destroy');

        Route::get('/code', fn() => view('codes'))->name('code.index');
        Route::post('/code', [CodeController::class, 'store'])->name('code.store');

        Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
        Route::post('/exams/store-manual', [ExamController::class, 'storeManual'])->name('exams.storeManual');
        Route::post('/exams/store-automatic', [ExamController::class, 'storeAutomatic'])->name('exams.storeAutomatic');
         Route::post('/exams/create-empty', [ExamController::class, 'createEmptyExam'])->name('exams.createEmpty');
        Route::post('/exams/store-chunk', [ExamController::class, 'storeAutomaticChunk'])->name('exams.storeChunk');
        Route::get('/exams/{id}/edit', [ExamController::class, 'edit'])->name('exams.edit');
        Route::put('/exams/{id}', [ExamController::class, 'update'])->name('exams.update');
        Route::delete('/exams/{id}', [ExamController::class, 'destroy'])->name('exams.destroy');
       
        Route::prefix('test-bank')->name('admin.test_bank.')->group(function () {
            // The main management page
            Route::get('/', [AdminTestBankController::class, 'index'])->name('index');

            Route::get('/question/edit', [AdminTestBankController::class, 'editQuestion'])->name('questions.edit');
            Route::delete('/question', [AdminTestBankController::class, 'destroyQuestion'])->name('questions.destroy');

            // The update route can use the simple question {id}
            Route::put('/question/{question}', [AdminTestBankController::class, 'updateQuestion'])->name('questions.update');


            Route::post('/courses', [AdminTestBankController::class, 'storeCourse'])->name('courses.store');
            Route::post('/subjects', [AdminTestBankController::class, 'storeSubject'])->name('subjects.store');
            Route::get('/courses/{course}/edit', [AdminTestBankController::class, 'editCourse'])->name('courses.edit');
            Route::put('/courses/{course}', [AdminTestBankController::class, 'updateCourse'])->name('courses.update');
            Route::delete('/courses/{course}', [AdminTestBankController::class, 'destroyCourse'])->name('courses.destroy');
            
            // Subject Management
            Route::get('/subjects/{subject}/edit', [AdminTestBankController::class, 'editSubject'])->name('subjects.edit');
            Route::put('/subjects/{subject}', [AdminTestBankController::class, 'updateSubject'])->name('subjects.update');
            Route::delete('/subjects/{subject}', [AdminTestBankController::class, 'destroySubject'])->name('subjects.destroy');


            // AJAX routes for the cascading dropdowns
            Route::get('/ajax/study-years/{facultyId}', [AdminTestBankController::class, 'getStudyYearsByFaculty'])->name('ajax.study_years');
            Route::get('/ajax/courses/{studyYearId}', [AdminTestBankController::class, 'getCoursesByStudyYear'])->name('ajax.courses');
            Route::get('/ajax/subjects/{courseId}', [AdminTestBankController::class, 'getSubjectsByCourse'])->name('ajax.subjects');
            Route::post('/ajax/store-chunk', [AdminTestBankController::class, 'storeAutomaticChunk'])->name('ajax.store_chunk');
            // We will add more routes here later for creating/deleting courses, subjects, and questions
        });

        // Foreign Links (This part is correctly configured for the new feature)
        Route::resource('foreign-links', ForeignLinkController::class)->except(['create']);
        Route::get('/ajax/foreign-links/{moduleId}', [ForeignLinkController::class, 'getForeignLinksByModule']);
    });
});

