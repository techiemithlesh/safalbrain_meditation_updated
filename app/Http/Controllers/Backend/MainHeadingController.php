<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MainHeading;
use Illuminate\Http\Request;

class MainHeadingController extends Controller
{



    public function edit()
{
    $headings = MainHeading::whereIn('key', ['main_heading1', 'main_heading2', 'main_heading3', 'main_heading4'])->get()->keyBy('key');

    return view('admin.pages.main_headings.main_heading_edit', compact('headings'));
}


    public function update(Request $request)
{
    $request->validate([
        'main_heading1' => 'required|string',
        'main_heading2' => 'required|string',
        'main_heading3' => 'required|string',
        'main_heading4' => 'required|string',
    ]);

    $headings = [
        'main_heading1' => $request->main_heading1,
        'main_heading2' => $request->main_heading2,
        'main_heading3' => $request->main_heading3,
        'main_heading4' => $request->main_heading4,
    ];

    foreach ($headings as $key => $value) {
        MainHeading::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    return redirect()->route('main_headings.edit')->with('success', 'Main Headings updated successfully.');
}


}
