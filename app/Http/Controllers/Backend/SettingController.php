<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use App\Models\Payment;

class SettingController extends Controller
{

    public function getPrice()
    {
        return DB::table('settings')->select('price')->first();
    }


    public function setPrice()
    {
        $price = $this->getPrice();


        return view('admin.pages.setting.setprice', compact('price'));
    }

    public function updatePrice(Request $request)
    {

        $setting = Setting::findOrFail(1);

        $request->validate([
            'price' => 'required|numeric',
        ]);

        $setting->update([
            'price' => $request->price,
        ]);

        return redirect()->route('setprice')->with('success', 'Price updated successfully.');
    }



    public function whatsapp()
    {
        $whatsappLink = Setting::value('whatsapp_link');
        // return $whatsappLink;
        return view('admin.pages.setting.set_whatsapp', ['whatsappLink' => $whatsappLink]);
    }

    public function update_whatsapp(Request $request)
    {
        // Validate the request data
        $request->validate([
            'whatsapp_link' => 'required|url',
        ]);
        $setting = Setting::firstOrFail();

        // Update the whatsapp_link field
        $setting->whatsapp_link = $request->whatsapp_link;


        $setting->save();

        return redirect()->back()->with('success', 'WhatsApp link updated successfully');
    }


    public function paymentSetting()
    {
        $setting = Setting::first(); // assuming single row settings
        return view('admin.pages.setting.payment', compact('setting'));
    }

    public function updatePaymentSetting(Request $request)
    {
        $request->validate([
            'payment_enabled' => 'required|boolean',
        ]);

        $setting = Setting::first();
        if ($setting) {
            $setting->is_payment_enable = $request->payment_enabled;
            $setting->save();
        }

        return redirect()->route('payment.setting')->with('success', 'Payment setting updated successfully!');
    }


}

