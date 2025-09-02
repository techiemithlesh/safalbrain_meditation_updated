<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    protected $razorpay;

    public function __construct()
    {
        $this->razorpay = new Api(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'));
    }

    public function getPrice()
    {
        $priceObject = DB::table('settings')->select('price')->first();

        if ($priceObject) {
            return (int) $priceObject->price;
        } else {
            return 0; // Return a default value if the price is not found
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
        return view('user.pages.payments.form', compact('price'));
    }


    public function processPayment(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20|regex:/^[0-9]{10,20}$/',
            'price' => 'required|numeric',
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
            'r_order_id' => $orderId ?? "",
            'r_payment_id' => $request->razorpay_payment_id,
            'status' => 1,
        ]);

        $whatsappGroupLink = DB::table('settings')->select('whatsapp_link')->first()->whatsapp_link;

        return redirect()->route('payment.success')->with(['message' => 'Your payment has been received successfully!', 'whatsappGroupLink' => $whatsappGroupLink]);
    }


    public function paymentSuccess()
    {
        return view('user.pages.payments.payment_success');
    }
    public function paymentFailure()
    {
        return view('payment.failure');
    }
}
