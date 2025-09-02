@extends('user.layout.master')

@section('title')
    <title>Payment Confirmation</title>
@endsection

<style>
    .whatapp_btn {
        background-color: #1dc5bc;
        color: white;
        border-radius: 10px;
    }

    .bold-and-styled {
        font-weight: bold;
        font-family: Arial, sans-serif;
    }
</style>

@section('content')
    @php
        $whatsappGroupLink = \App\Models\Setting::first()->whatsapp_link;
    @endphp

    <!-- Your modal markup -->
    <div id="paymentSuccessModal" class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-75">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md">
            <div class="p-6 text-center">
                <img src="https://safalbrain.com/public/assets/images/cong.png" class="mx-auto w-24 h-24" alt="Congratulations"/>
                <p class="mt-4 mb-3">You are just one step away from confirming your booking.</p>
                <h5 class="bold-and-styled">Join our WhatsApp Community to confirm your booking.</h5>
                <button type="button" onclick="window.location.href='{{ $whatsappGroupLink ?? '' }}';" class="whatapp_btn my-3 p-2">
                    Click here To Join WhatsApp সফল BRAIN Community.
                </button>
            </div>
            <div class="px-6 py-4 flex justify-end space-x-4 border-t border-gray-200">
                <a href="{{ route('home') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Back to Home</a>
                <button type="button" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded close">Close</button>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#paymentSuccessModal').removeClass('hidden');

            setTimeout(function() {
                $('#paymentSuccessModal').addClass('hidden');
                window.location.href = "{{ route('home') }}";
            }, 30000);

            $('.close').click(function() {
                $('#paymentSuccessModal').addClass('hidden');
                window.location.href = "{{ route('home') }}";
            });
        });
    </script>
@endsection
