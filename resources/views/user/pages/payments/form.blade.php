@extends('user.layout.master')

<style>
    .razorpay-payment-button {
        display: none !important;
    }
</style>

@section('content')
    <div class="container mx-auto py-10">
        <div class="flex justify-center">
            <div class="w-full max-w-md">
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h2 class="text-2xl font-semibold text-center text-gray-800 mb-6">{{ __('Payment Form') }}</h2>
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('process.payment') }}" id="payment-form">
                        @csrf
                        <div class="mb-4">
                            <label for="name" class="block text-gray-700">{{ __('Name') }}</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                autocomplete="name" autofocus
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="block text-gray-700">{{ __('Email') }}</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autocomplete="email"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="phone" class="block text-gray-700">{{ __('Phone') }}</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required
                                autocomplete="phone" pattern="[0-9]{10,20}"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('phone') border-red-500 @enderror">
                            @error('phone')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="city" class="block text-gray-700">{{ __('City') }}</label>
                            <input id="city" type="text" name="city" value="{{ old('city') }}"
                                autocomplete="city"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('city') border-red-500 @enderror">
                            @error('city')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <input type="hidden" value="{{ $price }}" id="price" name="price">
                        <input type="hidden" value="{{ $orderId }}" id="orderId" name="orderId">

                        <script src="https://checkout.razorpay.com/v1/checkout.js" data-key="{{ env('RAZORPAY_KEY_ID') }}"
                            data-amount="{{ $price * 100 }}" data-currency="INR" data-name="SAFAL BRAIN"
                            data-description="Webinar Joining Fee" data-image="{{ asset('frontend/images/safalbrain.com.png') }}"
                            data-prefill.name="Your Name" data-prefill.email="your@email.com" data-theme.color="#F37254"></script>

                        <div class="flex items-center justify-between">
                            <button type="submit" id="payment_btn"
                                class="payment_btn bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                {{ __('Proceed to Payment') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Client-side validation for phone number
        document.getElementById('phone').addEventListener('input', function(e) {
            var input = e.target.value;

            // Remove non-digit characters
            var sanitized = input.replace(/\D/g, '');

            if (sanitized.length < 10 || sanitized.length > 20) {
                e.target.setCustomValidity('Please Enter a valid Phone Number');
            } else {
                e.target.setCustomValidity('');
            }
        });

        // Client-side validation for email address
        document.getElementById('email').addEventListener('input', function(e) {
            var input = e.target.value;
            if (!/\S+@\S+\.\S+/.test(input)) {
                e.target.setCustomValidity('Invalid email address.');
            } else {
                e.target.setCustomValidity('');
            }
        });


        document.querySelector('.payment_btn').onclick = function(e) {
            e.preventDefault();

            var form = $("#payment-form");

            if (form[0].checkValidity()) {
                var formData = {
                    name: $('#name').val(),
                    email: $('#email').val(),
                    phone: $('#phone').val(),
                    city: $('#city').val(),
                    _token: '{{ csrf_token() }}'
                };

                var formData2 = {
                    ...formData,
                    price: $('#price').val(),
                    status: 1,
                }

                console.log(formData);


                $.ajax({
                    type: "POST",
                    url: "{{ route('payment.save') }}",
                    data: formData,
                    dataType: "json",
                    success: function(response) {
                        //console.log("Response", response);

                        form.submit();

                            // $.ajax({
                            //     type: "POST",
                            //     url: "{{ route('process.payment') }}",
                            //     data: formData2,
                            //     dataType: "json",
                            //     success: function(response) {
                            //         console.log("Payment processed successfully:", response);
                            //     },
                            //     error: function(xhr, status, error) {
                            //         console.error("Error processing payment:", error);
                            //     }
                            // });

                    }
                })

            }
        }
    </script>
@endsection
