<?php

use App\Models\Setting;

if (!function_exists('is_payment_enable')) {
    function is_payment_enable(): bool
    {
        $setting = Setting::first();
        return $setting && $setting->is_payment_enable == 1;
    }
}
