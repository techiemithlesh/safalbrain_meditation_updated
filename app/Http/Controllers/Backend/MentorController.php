<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use Illuminate\Http\Request;

class MentorController extends Controller
{
    public function editMentor()
    {
        $mentor = Mentor::firstOrFail();
        return view('admin.pages.mentor_update', compact('mentor'));
    }

   public function updateMentor(Request $request)
{
    $request->validate([
        'bg_color' => 'nullable|string',
        'main_heading' => 'required|string',
        'mentor_name' => 'required|string',
        'description' => 'required|string',
        'mentor_img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $mentor = Mentor::first(); // Fetch the first (and only) record

    if (!$mentor) {
        return redirect()->route('admin.mentor.edit')->with('error', 'Mentor record not found.');
    }

    $mentor->bg_color = $request->bg_color;
    $mentor->main_heading = $request->main_heading;
    $mentor->mentor_name = $request->mentor_name;
    $mentor->description = $request->description;

    if ($request->hasFile('mentor_img')) {
        // Unlink the previous image if it exists
        if ($mentor->mentor_img && file_exists(public_path($mentor->mentor_img))) {
            unlink(public_path($mentor->mentor_img));
        }

        // Save the new image
        $image = $request->file('mentor_img');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/mentors'), $imageName);
        $mentor->mentor_img = 'uploads/mentors/' . $imageName;
    }

    $mentor->save();

    return redirect()->route('admin.edit.mentor')->with('success', 'Mentor updated successfully.');
}

}
