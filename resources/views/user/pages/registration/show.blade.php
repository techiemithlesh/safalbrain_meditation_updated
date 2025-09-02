@extends('user.layout.master')

@section('title')
    <title>Registration - SAFALBRAIN</title>
@endsection

@section('content')
    <div class="container mx-auto py-10">
        <div class="flex justify-center">
            <div class="w-full max-w-md">
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h2 class="text-2xl font-semibold text-center text-gray-800 mb-6">{{ __('Registration Form') }}</h2>

                    {{-- Success Message --}}
                    <div id="success-message"
                        class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    </div>

                    {{-- Error Message --}}
                    <div id="error-message"
                        class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"></div>

                    {{-- Registration Form --}}
                    <form id="registration-form">
                        @csrf

                        {{-- Name --}}
                        <div class="mb-4">
                            <label for="name" class="block text-gray-700">{{ __('Name') }}</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                                autofocus
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>

                        {{-- Email --}}
                        <div class="mb-4">
                            <label for="email" class="block text-gray-700">{{ __('Email') }}</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autocomplete="email"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>

                        {{-- Phone --}}
                        <div class="mb-4">
                            <label for="phone" class="block text-gray-700">{{ __('Phone') }}</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required
                                autocomplete="phone" pattern="[0-9]{10,20}"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>

                        {{-- City --}}
                        <div class="mb-4">
                            <label for="city" class="block text-gray-700">{{ __('City') }}</label>
                            <input id="city" type="text" name="city" value="{{ old('city') }}" autocomplete="city"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>

                        {{-- Submit Button --}}
                        <div class="flex items-center justify-between">
                            <button type="submit" id="register_btn"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                {{ __('Register') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>


        $(document).ready(function () {

            // Handle AJAX form submission
            $('#registration-form').on('submit', function (e) {
                e.preventDefault();

                let formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('payment.save') }}",
                    type: "POST",
                    data: formData,
                    success: function (response) {
                        if (response.show_modal) {
                            window.showPaymentSuccessModal({
                                message: response.message || "Registration successful!",
                                whatsapp_link: response.whatsapp_link || '#',
                                autoCloseMs: 30000,
                                redirectAfterClose: "{{ route('home') }}"
                            });

                            $('#registration-form')[0].reset();
                            return;
                        }
                        // If backend says proceed to payment
                        if (response.proceed_to_payment) {
                            // Option A: redirect the user to payment form page
                            window.location.href = "{{ route('payment.form') }}";
                            return;
                        }

                        // If backend says proceed to payment
                        if (response.proceed_to_payment) {
                            // Option A: redirect the user to payment form page
                            window.location.href = "{{ route('payment.form') }}";
                            return;
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors || {};
                            // display validation errors on UI:
                            // Example: show in #error-message div
                            var msg = Object.values(errors).map(function (v) { return v[0]; }).join("\n");
                            alert(msg); // replace with nicer UI as needed
                        } else {
                            alert('Something went wrong. Please try again.');
                        }
                    }
                });
            });

            // Phone validation
            $('#phone').on('input', function () {
                var input = this.value.replace(/\D/g, '');
                if (input.length < 10 || input.length > 20) {
                    this.setCustomValidity('Please enter a valid Phone Number');
                } else {
                    this.setCustomValidity('');
                }
            });

            // Email validation
            $('#email').on('input', function () {
                if (!/\S+@\S+\.\S+/.test(this.value)) {
                    this.setCustomValidity('Invalid email address.');
                } else {
                    this.setCustomValidity('');
                }
            });

        });
    </script>
@endsection