<?php

namespace App\Http\Controllers;

use App\Models\Supporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // Use the File facade for local file operations
use Illuminate\Support\Str;

class SupporterController extends Controller
{

        public function index()
    {
        // Fetch all supporters, ordered by the 'order' column from lowest to highest.
        $supporters = Supporter::orderBy('order', 'asc')->get();
        
        // Pass the supporters to the new view file we are about to create.
        return view('admin-supporters', compact('supporters'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'required|string',
            'order' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $supporter = new Supporter();
        $supporter->name = $request->name;
        $supporter->bio = $request->bio;
        $supporter->order = $request->order;

        if ($request->hasFile('image')) {
            $imageFile = $request->file('image');
            // Create a unique name and move it to the local public disk
            $imageName = Str::uuid() . '.' . $imageFile->extension();
            $imageFile->move(public_path('images/supporters'), $imageName);
            $supporter->image = $imageName; // Store only the filename
        }

        $supporter->save();

        return redirect()->route('dashboard.supporters')->with('success', 'تم إضافة الداعم بنجاح.');
    }

    public function edit(Supporter $supporter)
    {
        return view('admin-supporters-edit', compact('supporter'));
    }

    /**
     * Update the specified supporter in storage.
     */
    public function update(Request $request, Supporter $supporter)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'required|string',
            'order' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete the old image from the local disk
            if ($supporter->image && File::exists(public_path('images/supporters/' . $supporter->image))) {
                File::delete(public_path('images/supporters/' . $supporter->image));
            }
            // Store the new image on the local disk
            $imageFile = $request->file('image');
            $imageName = Str::uuid() . '.' . $imageFile->extension();
            $imageFile->move(public_path('images/supporters'), $imageName);
            $supporter->image = $imageName;
        }

        $supporter->name = $request->name;
        $supporter->bio = $request->bio;
        $supporter->order = $request->order;
        $supporter->save();

        return redirect()->route('dashboard.supporters')->with('success', 'تم تحديث الداعم بنجاح.');
    }
    
    /**
     * Remove the specified supporter from storage.
     * CORRECTED: Uses forceDelete() to permanently remove the record.
     */
    public function destroy($id)
    {
        // 1. Manually find the supporter. This will fail with a 404 error if not found.
        $supporter = Supporter::findOrFail($id);
        
        // 2. Delete the associated image from the local disk.
        if ($supporter->image && File::exists(public_path('images/supporters/' . $supporter->image))) {
            File::delete(public_path('images/supporters/' . $supporter->image));
        }
        
        // 3. Use forceDelete() to permanently remove the record from the database.
        $supporter->forceDelete();
        
        // 4. Redirect back with a success message.
        return redirect()->route('dashboard.supporters')->with('success', 'تم حذف الداعم بنجاح.');
    }
}
