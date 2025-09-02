<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner6;
use Illuminate\Http\Request;

class Banner6Controller extends Controller
{
    public function edit()
    {
        $banner = Banner6::first();
        return view('admin.pages.banner6.create_update', compact('banner'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'main_heading' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $banner = Banner6::first();

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileNameWithExt = $file->getClientOriginalName();
            $filename = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;
            $path = public_path('uploads/banners');

            // Move the file to the uploads/banners directory
            $file->move($path, $fileNameToStore);

            // Delete the old thumbnail if it exists
            if ($banner->thumbnail && file_exists(public_path($banner->thumbnail))) {
                unlink(public_path($banner->thumbnail));
            }

            // Update the banner's thumbnail path
            $banner->thumbnail = 'uploads/banners/' . $fileNameToStore;
        }

        $banner->main_heading = $request->input('main_heading');
        $banner->description = $request->input('description');
        $banner->save();

        return redirect()->back()->with('success', 'Banner updated successfully!');
    }
}
