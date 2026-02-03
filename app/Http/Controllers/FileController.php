<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File as FileFacade;
use Illuminate\Support\Facades\Response; // Import the Response facade

class FileController extends Controller
{
    // ... other methods (index, store, update, etc.) remain unchanged ...
    public function index()
    {
        return view('file');
    }

    public function create(Module $module)
    {
        return view('files.create', compact('module'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file_path' => 'required|file',
            'module_id' => 'required|exists:modules,id',
        ]);

        try {
            $uploadedFile = $request->file('file_path');
            $originalFileName = $uploadedFile->getClientOriginalName();
            $uniqueFileName = time() . '_' . uniqid() . '.' . $uploadedFile->getClientOriginalExtension();
            $destinationPath = public_path('courses');

            if (!FileFacade::isDirectory($destinationPath)) {
                FileFacade::makeDirectory($destinationPath, 0777, true, true);
            }

            $uploadedFile->move($destinationPath, $uniqueFileName);

            File::create([
                'name' => $request->name,
                'file_path' => $uniqueFileName,
                'original_filename' => $originalFileName,
                'module_id' => $request->module_id,
            ]);

            return redirect()->route('file.index')->with('success', 'File uploaded successfully.');
        } catch (\Exception $e) {
            Log::error('File upload failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to upload file. Please try again.');
        }
    }

    public function show(Module $module, File $file)
    {
        return view('files.show', compact('module', 'file'));
    }

    public function edit($id)
    {
        $file = File::findOrFail($id);
        $lesson = $file->module->lesson;
        $modulesInSameLesson = $lesson->modules;

        return view('file_edit', compact('file', 'modulesInSameLesson'));
    }

    public function update(Request $request, $id)
    {
        $file = File::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'file_path' => 'nullable|file',
            'module_id' => 'nullable|exists:modules,id',
        ]);

        try {
            $file->name = $request->name;

            if ($request->hasFile('file_path')) {
                $oldFilePath = public_path('courses/' . $file->file_path);
                if (FileFacade::exists($oldFilePath)) {
                    FileFacade::delete($oldFilePath);
                }

                $uploadedFile = $request->file('file_path');
                $originalFileName = $uploadedFile->getClientOriginalName();
                $uniqueFileName = time() . '_' . uniqid() . '.' . $uploadedFile->getClientOriginalExtension();
                $destinationPath = public_path('courses');
                
                if (!FileFacade::isDirectory($destinationPath)) {
                    FileFacade::makeDirectory($destinationPath, 0777, true, true);
                }
                $uploadedFile->move($destinationPath, $uniqueFileName);

                $file->file_path = $uniqueFileName;
                $file->original_filename = $originalFileName; 
            }

            if ($request->filled('module_id') && $request->module_id != $file->module_id) {
                $file->module_id = $request->module_id;
            }

            $file->save();

            return redirect()->route('file.index')->with('success', 'File updated successfully.');
        } catch (\Exception $e) {
            Log::error('File update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update file. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            $file = File::findOrFail($id);
            $filePath = public_path('courses/' . $file->file_path);

            if (FileFacade::exists($filePath)) {
                FileFacade::delete($filePath);
            }

            $file->delete();

            return response()->json(['success' => true, 'message' => 'File deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('File deletion failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to delete file. Please try again.'], 500);
        }
    }
    
    /**
     * Handles file downloads with robust headers to prevent renaming issues.
     * FINAL FIX: Manually builds the response for maximum control.
     */
    public function download($id)
    {
        $file = File::findOrFail($id);
        $filePath = public_path('courses/' . $file->file_path); 

        if (!FileFacade::exists($filePath)) {
            abort(404, 'الملف غير موجود');
        }

        $downloadName = $file->original_filename ?? ($file->name . '.' . pathinfo($file->file_path, PATHINFO_EXTENSION));
        
        // Manually read the file's contents into memory.
        $fileContents = FileFacade::get($filePath);

        // These headers provide the most direct and forceful instructions to the browser.
        $headers = [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => "attachment; filename=\"{$downloadName}\"",
            'Content-Length' => FileFacade::size($filePath)
        ];

        // Manually create the response using the Response facade. This bypasses
        // higher-level helpers and gives us direct control over the output.
        return Response::make($fileContents, 200, $headers);
    }

    // ... other AJAX methods remain unchanged ...
    public function getLessonsByCourse($courseId)
    {
        return response()->json(
            \App\Models\Lesson::where('course_id', $courseId)->get()
        );
    }

    public function getModulesByLesson($lessonId)
    {
        return response()->json(
            \App\Models\Module::where('lesson_id', $lessonId)->get()
        );
    }

    public function getFilesByModule($moduleId)
    {
        return response()->json(
            \App\Models\File::where('module_id', $moduleId)->get()
        );
    }

    public function getModulesByLessonForEdit($lessonId)
    {
        $modules = Module::where('lesson_id', $lessonId)->get();
        return response()->json($modules);
    }
}

