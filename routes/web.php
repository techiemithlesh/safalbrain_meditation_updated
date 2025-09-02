<?php

use App\Http\Controllers\Backend\BackendController;
use App\Http\Controllers\Backend\Banner4Controller;
use App\Http\Controllers\Backend\Banner5Controller;
use App\Http\Controllers\Backend\Banner6Controller;
use App\Http\Controllers\Backend\Banner7Controller;
use App\Http\Controllers\Backend\Banner8Controller;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\MainHeadingController;
use App\Http\Controllers\Backend\MentorController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Backend\WorkshopController;
use App\Http\Controllers\Backend\SettingController;

use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\RegistrationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;



Route::get('/', [FrontendController::class, 'index'])->name('home');

// REGISTRATION
Route::get('/registration', [RegistrationController::class, 'index'])->name('registration.form');

// PAYMENT
Route::get('/payment', [PaymentController::class, 'payment_form'])->name('payment.form');
Route::post('/process-payment', [PaymentController::class, 'processPayment'])->name('process.payment');
Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
Route::post('/payment/form/save', [PaymentController::class, 'paymentStore'])->name('payment.save');

Route::middleware('auth')->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('dashboard', [BackendController::class, 'index'])->name('dashboard');
        // Display the form to edit header
        Route::get('header/edit', [BackendController::class, 'editHeader'])->name('admin.header.edit');
        Route::post('header/update', [BackendController::class, 'updateHeader'])->name('admin.header.update');

        // BANNER 1
        Route::get('/banner1/edit', [BackendController::class, 'editHeroBanner'])->name('admin.edit_banner1');
        Route::post('/banner1/update/{banner1}', [BackendController::class, 'updateHeroBanner'])->name('admin.banner1.update');

        // Bonus
        Route::get('/all/bonus', [BackendController::class, 'bonus_view'])->name('bonuses.all');
        Route::get('/create/bonus', [BackendController::class, 'createBonus'])->name('bonuses.create');
        Route::post('/store/bonus', [BackendController::class, 'storeBonus'])->name('bonuses.store');
        Route::get('/bonuses/{bonus}/edit', [BackendController::class, 'editBonus'])->name('bonuses.edit');
        Route::put('/update/bonuses/{bonus}', [BackendController::class, 'updateBonus'])->name('bonuses.update');
        Route::delete('/delete/bonuses/{bonus}', [BackendController::class, 'deleteBonus'])->name('bonuses.destroy');


        // TESTIMONIALS
        Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
        Route::get('/testimonials/create', [TestimonialController::class, 'create'])->name('testimonials.create');
        Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
        Route::get('/testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
        Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
        Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');


        // MENTOR
        Route::get('/admin/mentor/edit', [MentorController::class, 'editMentor'])->name('admin.edit.mentor');
        Route::post('/admin/mentor/update', [MentorController::class, 'updateMentor'])->name('admin.mentor.update');

        // WORKSHOP
        Route::get('/workshop/edit', [WorkshopController::class, 'editWorkShop'])->name('admin.edit.workshop');
        Route::post('/workshop/update', [WorkshopController::class, 'updateWorkShop'])->name('admin.update.workshop');

        // BANNER 3
        Route::get('/banner3/all', [BannerController::class, 'banner3_list'])->name('admin.banner3.list');
        Route::get('/banner3/create', [BannerController::class, 'banner3_create'])->name('admin.banner3.create');
        Route::post('/banner3/store', [BannerController::class, 'banner3_store'])->name('admin.banner3.store');
        Route::get('/banner3/edit/{banner}', [BannerController::class, 'banner3_edit'])->name('admin.banner3.edit');
        Route::put('/banner3/update/{banner}', [BannerController::class, 'banner3_update'])->name('admin.banner3.update');
        Route::delete('/banner3/delete/{banner}', [BannerController::class, 'banner3_delete'])->name('admin.banner3.delete');

        //BANNER 4
        Route::get('/banner4/create', [Banner4Controller::class, 'eidtOrCreate'])->name('admin.banner4.create');
        Route::post('/banner4', [Banner4Controller::class, 'store'])->name('admin.banner4.store');
        Route::get('/banner4', [Banner4Controller::class, 'index'])->name('admin.banner4.index');

        // BANNER 5
        Route::get('banner5/edit', [Banner5Controller::class, 'edit'])->name('admin.banner5.edit');
        Route::put('banner5/update', [Banner5Controller::class, 'update'])->name('admin.banner5.update');

        // BANNER 6
        Route::get('/admin/banner6/edit', [Banner6Controller::class, 'edit'])->name('admin.banner6.edit');
        Route::put('/admin/banner6/update', [Banner6Controller::class, 'update'])->name('admin.banner6.update');

        // BANNER 7
        Route::get('banner7/edit', [Banner7Controller::class, 'edit'])->name('admin.banner7.edit');
        Route::put('banner7/update', [Banner7Controller::class, 'update'])->name('admin.banner7.update');

        // BANNER 8
        Route::get('/banner8/all', [Banner8Controller::class, 'banner3_list'])->name('admin.banner8.list');
        Route::get('/banner8/create', [Banner8Controller::class, 'banner3_create'])->name('admin.banner8.create');
        Route::post('/banner8/store', [Banner8Controller::class, 'banner3_store'])->name('admin.banner8.store');
        Route::get('/banner8/edit/{banner}', [Banner8Controller::class, 'banner3_edit'])->name('admin.banner8.edit');
        Route::put('/banner8/update/{banner}', [Banner8Controller::class, 'banner_update'])->name('admin.banner8.update');
        Route::delete('/banner8/delete/{banner}', [Banner8Controller::class, 'banner3_delete'])->name('admin.banner8.delete');

        //Payment
        Route::get('/customer/payment/list', [BackendController::class, 'customerPayment'])->name('payment.list');
        Route::delete('/admin/payments/{payment}', [BackendController::class, 'destroyPayment'])->name('payments.destroy');

        // PAYMENT REGISTRATION
        Route::get('/payment/registration/list', [BackendController::class, 'paymentRegistrationList'])->name('enquiry.list');

        // MAIN HEADING
        Route::get('main_headings/edit', [MainHeadingController::class, 'edit'])->name('main_headings.edit');
        Route::post('main_headings/update', [MainHeadingController::class, 'update'])->name('main_headings.update');

        // SETTING
        Route::get('/set/price', [SettingController::class, 'setPrice'])->name('setprice');
        Route::post('/settings', [SettingController::class, 'updatePrice'])->name('updateprice');
        Route::get('/whatsapp/setting', [SettingController::class, 'whatsapp'])->name('whatsapp.setting');
        Route::PUT('/whatsapp/setting/update', [SettingController::class, 'update_whatsapp'])->name('whatsapp.setting.update');
        // Payment Settings
        Route::get('/payment/setting', [SettingController::class, 'paymentSetting'])->name('payment.setting');
        Route::put('/payment/setting/update', [SettingController::class, 'updatePaymentSetting'])->name('payment.setting.update');

    });
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
