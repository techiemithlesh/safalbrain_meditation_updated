<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner3;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function banner3_list()
    {

        $banners = Banner3::paginate(10);
        return view('admin.pages.banner3.banner_list', compact('banners'));
    }

    public function banner3_create()
    {
        return view('admin.pages.banner3.create');
    }

    public function banner3_store(Request $request)
    {

        $request->validate([
            'thumbnail' => 'required|image|dimensions:width=1203,height=503',
            'description' => 'required',
            'status' => 'required|in:active,disable'
        ]);

        // return $request;

        $banner = new Banner3();

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = 'uploads/banners/' . $filename;
            $file->move(public_path('uploads/banners'), $filename);
            $banner->thumbnail = $filePath;
        }

        $banner->description = $request->input('description');
        $banner->status = $request->input('status');
        $banner->save();

        return redirect()->route('admin.banner3.list')->with('success', 'Banner created successfully!');
    }

    public function banner3_edit(Request $request, Banner3 $banner)
    {
        return view('admin.pages.banner3.edit', compact('banner'));
    }


    public function banner3_update(Request $request, Banner3 $banner)
    {
        $request->validate([
            'thumbnail' => 'nullable|image|dimensions:width=1203,height=503',
            'description' => 'required|string',
            'status' => 'required|in:active,disable'
        ]);

        // Delete old image if a new one is uploaded
        if ($request->hasFile('thumbnail')) {
            if ($banner->thumbnail) {
                unlink(public_path($banner->thumbnail));
            }

            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = 'uploads/banners/' . $filename;
            $file->move(public_path('uploads/banners'), $filename);
            $banner->thumbnail = $filePath;
        }

        $banner->description = $request->input('description');
        $banner->status = $request->input('status');
        $banner->save();

        return redirect()->route('admin.banner3.list')->with('success', 'Banner updated successfully!');
    }

    public function banner3_delete(Banner3 $banner)
    {

        if ($banner->thumbnail) {
            unlink(public_path($banner->thumbnail));
        }


        $banner->delete();

        return redirect()->route('admin.banner3.list')->with('success', 'Banner deleted successfully!');
    }



}
