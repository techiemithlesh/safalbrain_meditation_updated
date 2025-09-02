<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner5;
use Illuminate\Http\Request;

class Banner5Controller extends Controller
{
    public function edit()
    {
        $banner = Banner5::first();

        return view('admin.pages.banner5.create_update', compact('banner'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'bg_color' => 'required|string|max:7',
            'box_bg_color' => 'required|string|max:7',
            'box_txt_color' => 'required|string|max:7',
            'desc_txt_color' => 'required|string|max:7',
            'desc1' => 'nullable|string',
            'desc2' => 'nullable|string',
            'desc3' => 'nullable|string',
        ]);

        // Retrieve the first record or create a new instance if none exists
        $banner = Banner5::firstOrNew();

        // Update the record with validated data
        $banner->fill($request->all());
        $banner->save();

        return redirect()->back()->with('success', 'Banner updated successfully!');
    }
}
