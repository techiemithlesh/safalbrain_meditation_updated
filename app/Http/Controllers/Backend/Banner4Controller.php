<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner4;
use App\Models\Banner4Description;
use Illuminate\Http\Request;

class Banner4Controller extends Controller
{


    public function eidtOrCreate()
    {
        $banner = Banner4::first();
        $descriptions = $banner ? $banner->descriptions->sortBy('day_number') : [];
        // return $descriptions;
        return view('admin.pages.banner4.create_update', compact('banner', 'descriptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bg_color' => 'required|string',
            'box_color' => 'required|string',
            'no_of_days' => 'required|integer|min:1|max:7',
            'descriptions.*' => 'nullable|string'
        ]);

        // Check if a Banner4 record exists
        $banner = Banner4::first();

        if ($banner) {
            // Update existing record
            $banner->bg_color = $request->input('bg_color');
            $banner->box_color = $request->input('box_color');
            $banner->no_of_days = $request->input('no_of_days');
            $banner->save();
        } else {
            // Create new record
            $banner = Banner4::create($request->all());
        }

        // Clear existing descriptions
        $banner->descriptions()->delete();

        // Create new descriptions
        // Create new descriptions
        foreach ($request->input('descriptions') as $day => $description) {
            if (!is_null($description) && $day < $request->input('no_of_days')) {
                $banner->descriptions()->create([
                    'day_number' => $day + 1,
                    'description' => $description
                ]);
            }
        }

        return redirect()->route('admin.banner4.create')->with('success', 'Banner created/updated successfully!');
    }


}
