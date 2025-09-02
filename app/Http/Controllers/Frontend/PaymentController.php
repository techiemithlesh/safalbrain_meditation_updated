<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api;


class PaymentController extends Controller
{
    protected $razorpay;

    public function __construct()
    {
        // Initialize Razorpay API with key and secret
        $this->razorpay = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));
    }

    public function getPrice()
    {
        $priceObject = DB::table('settings')->select('price')->first();

        if ($priceObject) {
            return (int) $priceObject->price;
        } else {
            return 0;
        }
    }

    public function payment_form()
    {
        $price = $this->getPrice();
        $order = $this->razorpay->order->create([
            'amount' => $price * 100, // Amount in paisa
            'currency' => 'INR',
            'receipt' => 'order_rcptid_' . time(),
            'payment_capture' => 1
        ]);
        $orderId = $order->id;
        return view('user.pages.payments.form', compact('price', 'orderId'));
    }

    public function processPayment_old(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20|regex:/^[0-9]{10,20}$/',
            'price' => 'required|numeric',
            'orderId' => 'required|string',
        ], [
            'phone.regex' => 'The phone number format is invalid. Please enter a valid phone number.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $price = $request->price;

        // Create a new payment record in your database
        $payment = Payment::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'price' => $price,
            'r_order_id' => $request->orderId,
            'r_payment_id' => $request->razorpay_payment_id,
            'status' => 1,
        ]);

        $whatsappGroupLink = DB::table('settings')->select('whatsapp_link')->first()->whatsapp_link;

        return redirect()->route('payment.success')->with(['message' => 'Your payment has been received successfully!', 'whatsappGroupLink' => $whatsappGroupLink]);
    }

    public function processPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20|regex:/^[0-9]{10,20}$/',
            'price' => 'required|numeric',
            'orderId' => 'required|string',
        ], [
            'phone.regex' => 'The phone number format is invalid. Please enter a valid phone number.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $price = $request->price;

        // Save payment
        $payment = Payment::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'price' => $price,
            'r_order_id' => $request->orderId,
            'r_payment_id' => $request->razorpay_payment_id,
            'status' => 1,
        ]);

        $whatsappGroupLink = DB::table('settings')
            ->select('whatsapp_link')
            ->first()
            ->whatsapp_link;

        // Redirect with modal flag
        return redirect()->route('home')->with([
            'showPaymentSuccessModal' => true,
            'message' => 'Your payment has been received successfully!',
            'whatsappGroupLink' => $whatsappGroupLink,
        ]);
    }


    public function paymentSuccess()
    {
        return view('user.pages.payments.payment_success');
    }

    public function paymentFailure()
    {
        return view('payment.failure');
    }

    // public function paymentStore(Request $request){
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required|string',
    //         'email' => 'required|email',
    //         'phone' => 'required|string|max:20|regex:/^[0-9]{10,20}$/',
    //         'city' => 'required|string',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['errors' => $validator->errors()], 422);
    //     }

    //     $registration = DB::table('payment_registration')->insertGetId([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'phone' => $request->phone,
    //         'city' => $request->city,
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ]);

    //     // Return a JSON response indicating success
    //     return response()->json([
    //         'status' => true,
    //         'registration_id' => $registration,
    //         'message' => 'Registration data saved successfully'
    //     ]);

    // }

    public function paymentStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string|max:20|regex:/^[0-9]{10,20}$/',
            'city' => 'required|string',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $registration = DB::table('payment_registration')->insertGetId([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Read settings
        $settings = DB::table('settings')->select('is_payment_enable', 'whatsapp_link')->first();

        // If payment disabled -> show modal (AJAX -> JSON; non-AJAX -> redirect with flash)
        if ($settings && $settings->is_payment_enable == 0) {
            $payload = [
                'status' => true,
                'show_modal' => true,
                'message' => 'Your registration has been completed successfully!',
                'whatsapp_link' => $settings->whatsapp_link,
                'registration_id' => $registration
            ];

            if ($request->expectsJson()) {
                return response()->json($payload, 200);
            }

            // Non-AJAX fallback -> redirect and set session flash for modal
            return redirect()->route('home')->with([
                'showPaymentSuccessModal' => true,
                'message' => $payload['message'],
                'whatsappGroupLink' => $payload['whatsapp_link'],
            ]);
        }

        // Payment enabled -> return JSON for AJAX or redirect to payment form for non-AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'proceed_to_payment' => true,
                'registration_id' => $registration,
                'message' => 'Registration saved. Proceed to payment.'
            ], 200);
        }

        // non-AJAX: redirect to payment form (optionally pass registration id via session)
        return redirect()->route('payment.form')->with('registration_id', $registration);
    }


}
