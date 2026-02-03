<?php

namespace App\Http\Controllers;

use App\Models\Audio;
use App\Models\Module;
use App\Models\Lesson; // Added Lesson model for fetching modules by lesson
use App\Models\Course; // Added Course model for initial courses on audio page
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // For error logging
use Illuminate\Support\Facades\Storage; // Keep if you decide to re-enable file uploads later

class AudioController extends Controller
{
    /**
     * Display a listing of the audios (admin management page).
     * This method will now fetch courses for the initial dropdown.
     */
    public function index()
    {
        // Assuming admin's courses are linked via studyYear, similar to FileController
        $courses = auth()->user()->studyYear->courses ?? [];
        return view('audio', compact('courses'));
    }

    /**
     * Show the form for creating a new audio. (Not directly used with the new combined view)
     */
    public function create(Module $module)
    {
        return view('audios.create', compact('module'));
    }

    /**
     * Store a newly created audio in storage.
     * Adjusted to take module_id from request and handle audio link.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255', // Audio Title
            'audio_link' => 'required|url',     // Audio Link
            'module_id' => 'required|exists:modules,id',
        ]);

        try {
            Audio::create([
                'name' => $request->name,
                'audio' => $request->audio_link, // Using 'audio' for audio link as per your model/blade
                'module_id' => $request->module_id,
            ]);

            return redirect()->route('audio.index')->with('success', 'تم إضافة الملف الصوتي بنجاح.');
        } catch (\Exception $e) {
            Log::error('Audio store failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'فشل في إضافة الملف الصوتي. الرجاء المحاولة مرة أخرى.');
        }
    }

    /**
     * Display the specified audio. (Not directly used for admin management page)
     */
    public function show(Module $module, Audio $audio)
    {
        return view('audios.show', compact('module', 'audio'));
    }

    /**
     * Show the form for editing the specified audio.
     * Adjusted to fetch modules within the same lesson for the dropdown.
     */
    public function edit($id)
    {
        $audio = Audio::findOrFail($id);
        // Get the lesson associated with the audio's module
        $lesson = $audio->module->lesson;
        // Get all modules belonging to that lesson
        $modulesInSameLesson = $lesson->modules;

        return view('audio_edit', compact('audio', 'modulesInSameLesson'));
    }

    /**
     * Update the specified audio in storage.
     * Handles updating title, link, and optionally changing the module.
     */
    public function update(Request $request, $id)
    {
        $audio = Audio::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'audio_link' => 'required|url', // Audio Link
            'module_id' => 'nullable|exists:modules,id', // Module change is optional
        ]);

        try {
            $audio->name = $request->name;
            $audio->audio = $request->audio_link; // Update audio link

            // Handle module change if a new module_id is provided
            if ($request->filled('module_id') && $request->module_id != $audio->module_id) {
                $audio->module_id = $request->module_id;
            }

            $audio->save();

            return redirect()->route('audio.index')->with('success', 'تم تحديث الملف الصوتي بنجاح.');
        } catch (\Exception $e) {
            Log::error('Audio update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'فشل في تحديث الملف الصوتي. الرجاء المحاولة مرة أخرى.');
        }
    }

    /**
     * Remove the specified audio from storage.
     */
    public function destroy($id)
    {
        try {
            $audio = Audio::findOrFail($id);
            // If you were storing actual files, you'd delete them here.
            // Since it's a link, no file deletion from storage is needed.
            // If you had a 'download' method, that would use the link directly.

            $audio->delete();

            return response()->json(['success' => true, 'message' => 'تم حذف الملف الصوتي بنجاح.']);
        } catch (\Exception $e) {
            Log::error('Audio deletion failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'فشل في حذف الملف الصوتي. الرجاء المحاولة مرة أخرى.'], 500);
        }
    }

    // The download method was commented out and seemed to imply file storage.
    // If you need to enable download of external links, this method would need to be re-thought.
    // For now, it's not implemented as per the link-based approach.
    // public function download(Module $module, Audio $audio)
    // {
    //     return Storage::download($audio->audio, $audio->name . '.' . pathinfo($audio->audio, PATHINFO_EXTENSION));
    // }

    /**
     * AJAX: Get audios by module ID.
     * @param int $moduleId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAudiosByModule($moduleId)
    {
        return response()->json(
            Audio::where('module_id', $moduleId)->get()
        );
    }

    /**
     * AJAX: Get modules by lesson ID for the audio edit form.
     * This is a new AJAX endpoint, similar to the one for files/videos.
     * @param int $lessonId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getModulesByLessonForEdit($lessonId)
    {
        $modules = Module::where('lesson_id', $lessonId)->get();
        return response()->json($modules);
    }
}
