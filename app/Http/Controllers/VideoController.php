<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Module;
// ... other use statements
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VideoController extends Controller
{
    // ... index(), create(), data(), show(), edit(), destroy(), and AJAX methods remain the same ...
    public function index() { /* ... */ }
    public function create(Module $module) { /* ... */ }
    public function data(Request $request) { /* ... */ }
    public function show(Module $module, Video $video) { /* ... */ }
    public function edit($id)
    {
        // Use find() instead of findOrFail() to prevent the automatic 404 error.
        $video = Video::find($id);

        // Manually check if the video was found.
        if (!$video) {
            // If not found, redirect back with an error message.
            return redirect()->route('video.index')->with('error', 'لم يتم العثور على الفيديو المطلوب.');
        }

        // If the video IS found, proceed as normal.
        $lesson = $video->module->lesson;
        $modulesInSameLesson = $lesson->modules;

        return view('video_edit', compact('video', 'modulesInSameLesson'));
    }   
    public function getModulesByLessonForEdit($lessonId) { /* ... */ }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'video_link' => 'required|url',
            'module_id' => 'required|exists:modules,id',
            'type' => 'required|in:our_videos,lectures_videos,other_videos', // Corrected
        ]);

        try {
            Video::create([
                'name' => $request->name,
                'desc' => $request->video_link,
                'module_id' => $request->module_id,
                'type' => $request->type,
            ]);
            return redirect()->route('video.index')->with('success', 'تم إضافة الفيديو بنجاح.');
        } catch (\Exception $e) {
            Log::error('Video store failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'فشل في إضافة الفيديو. الرجاء المحاولة مرة أخرى.');
        }
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'video_link' => 'required|url',
            'module_id' => 'nullable|exists:modules,id',
            'type' => 'required|in:our_videos,lectures_videos,other_videos', // Corrected
        ]);

        try {
            $video->name = $request->name;
            $video->desc = $request->video_link;
            $video->type = $request->type;

            if ($request->filled('module_id') && $request->module_id != $video->module_id) {
                $video->module_id = $request->module_id;
            }

            $video->save();
            return redirect()->route('video.index')->with('success', 'تم تحديث الفيديو بنجاح.');
        } catch (\Exception $e) {
            Log::error('Video update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'فشل في تحديث الفيديو. الرجاء المحاولة مرة أخرى.');
        }
    }
 // START: ADD THE REQUIRED METHOD HERE
    /**
     * AJAX: Get videos by module ID.
     * This method responds to the JavaScript request to populate the video dropdown.
     * @param int $moduleId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getVideosByModule($moduleId)
    {
        try {
            // Find all videos for the given module, selecting only the columns we need.
            $videos = \App\Models\Video::where('module_id', $moduleId)
                           ->select('id', 'name') // More efficient than selecting all columns
                           ->get();
            
            // Always return a valid JSON response, even if it's an empty array.
            return response()->json($videos);

        } catch (\Exception $e) {
            // If any error occurs, log it for debugging.
            \Illuminate\Support\Facades\Log::error("Failed to fetch videos for module {$moduleId}: " . $e->getMessage());

            // Return a valid JSON error response to prevent frontend errors.
            return response()->json(['error' => 'An error occurred while fetching videos.'], 500);
        }
    }
    
    public function destroy($id)
    {
        try {
            $video = Video::findOrFail($id);
            $video->delete();

            // Return a success response in JSON format
            return response()->json(['success' => true, 'message' => 'تم حذف الفيديو بنجاح.']);

        } catch (\Exception $e) {
            Log::error('Video deletion failed: ' . $e->getMessage());
            
            // Return an error response in JSON format
            return response()->json(['success' => false, 'message' => 'فشل في حذف الفيديو. الرجاء المحاولة مرة أخرى.'], 500);
        }
    }

}