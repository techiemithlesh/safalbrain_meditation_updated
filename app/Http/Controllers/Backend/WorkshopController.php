<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner2;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function editWorkShop()
    {
        $workshop = Banner2::firstOrFail();

        return view('admin.pages.workshop.edit_workshop', compact('workshop'));
    }


    public function updateWorkShop(Request $request)
    {
        $workshop = Banner2::firstOrFail();

        $request->validate([
            'bg_color' => 'nullable|string|size:7',
            'top_heading_bg_color' => 'nullable|string|size:7',
            'top_heading_txt_color' => 'nullable|string|size:7',
            'top_heading_txt' => 'nullable|string',
            'top_sub_heading' => 'nullable|string',
            'workshop_start_date' => 'required|date',
            'workshop_end_date' => 'required|date',
            'workshop_start_time' => 'nullable|date_format:H:i',
            'workshop_end_time' => 'nullable|date_format:H:i',
        ], [
            'workshop_start_time.date_format' => 'The workshop start time must match the format HH:MM.',
            'workshop_end_time.date_format' => 'The workshop end time must match the format HH:MM.',
        ]);

        $workshop->update($request->all());

        // Recalculate and update the number of days
        $startDate = Carbon::parse($workshop->workshop_start_date);
        $endDate = Carbon::parse($workshop->workshop_end_date);
        $noOfDays = $startDate->diffInDays($endDate) + 1; // Include both start and end dates
        $workshop->update(['no_of_days' => $noOfDays]);

        return redirect()->route('admin.edit.workshop')->with('success', 'Workshop updated successfully!');
    }
}
