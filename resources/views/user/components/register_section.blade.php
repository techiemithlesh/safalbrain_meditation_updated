@php
    use Carbon\Carbon;

    $workshop = App\Models\Banner2::firstOrFail();

    // Calculate the number of days
    $workshopStartDate = Carbon::parse($workshop->workshop_start_date);
    $workshopEndDate = Carbon::parse($workshop->workshop_end_date);

    // Format times with AM/PM
    $startTime = Carbon::parse($workshop->workshop_start_time)->format('h:i A');
    $endTime = Carbon::parse($workshop->workshop_end_time)->format('h:i A');

    // Calculate offer end time
    $offerEndTime = Carbon::parse($workshop->workshop_start_date . ' ' . $workshop->workshop_start_time);

    $header = App\Models\Header::firstOrFail();

    // Get the days of the week
    $startDay = $workshopStartDate->format('l'); // Get the abbreviated name of the start day
    $endDay = $workshopEndDate->format('l');

    //settings
    $setting = App\Models\Setting::first();

@endphp

<div class="w-full bg-[#212121] px-1 pb-3">
    <div class="flex justify-center items-center flex-col h-full gap-5">
        <button
            class="text-[{{ $workshop->top_heading_txt_color }}] rounded-full bg-[{{ $workshop->top_heading_bg_color }}] py-[10px] px-[24px] font-semibold mt-10">
            "{{ $workshop->top_heading_txt }}"
        </button>
        <p class="text-white text-center">{{ $workshop->top_sub_heading }}</p>
        <div class="bg-[#404040] rounded-[40px] w-[278px] md:w-[340px] py-[24px] px-[20px] mb-8 mt-4">
            <p class="text-white text-center font-medium text-[16px] sm:text-[20px]">{{ $workshop->no_of_days }} days
                workshop <br>
                {{ $startDay }} to {{ $endDay }}<br>
                Date {{ $workshop->workshop_start_date }} to {{ $workshop->workshop_end_date }}<br>
                {{ \Carbon\Carbon::parse($workshop->workshop_start_time)->format('h:i A') }} to
                {{ \Carbon\Carbon::parse($workshop->workshop_end_time)->format('h:i A') }}
            </p>
        </div>
        <div>
            <p id="countdown" class="countdown text-white text-[24px] font-medium text-center mb-3">offer ends in</p>
            <div class="flex gap-[5px]">
                <div>
                    <button class="days bg-white text-[#0EC727] rounded-full py-[6px] px-[9px]">02</button>
                    <p class="text-[#FFFFFF] text-[10px]">Days</p>
                </div>
                <div>
                    <button class="hours bg-white text-[#0EC727] rounded-full py-[6px] px-[9px]">04</button>
                    <p class="text-[#FFFFFF] text-[10px]">Hours</p>
                </div>
                <div>
                    <button class="minutes bg-white text-[#0EC727] rounded-full py-[6px] px-[9px]">05</button>
                    <p class="text-[#FFFFFF] text-[10px]">Minutes</p>
                </div>
                <div>
                    <button class="seconds bg-white text-[#0EC727] rounded-full py-[6px] px-[9px]">24</button>
                    <p class="text-[#FFFFFF] text-[10px]">Seconds</p>
                </div>
            </div>
        </div>
        <!-- <div class="rounded-full bg-[#046A38] py-[14px] px-[45px]">
            <a href="{{ route('payment.form') }}" class="text-white">{{ $header->btn_text }}</a>
        </div> -->

        <div class="rounded-full bg-[#046A38] py-[14px] px-[45px]">
            @if($setting && $setting->is_payment_enable)
                <a href="{{ route('payment.form') }}" class="text-white">{{ $header->btn_text }}</a>
            @else
                <a href="{{ route('registration.form') }}" class="text-white">{{ $header->btn_text }}</a>
            @endif
        </div>


    </div>
</div>

<script>
    // Set the date to count down to
    var offerEndTime = new Date("{{ $offerEndTime->format('M d, Y H:i:s') }}").getTime();

    // Update the countdown every second
    var x = setInterval(function () {
        // Get the current date and time
        var now = new Date().getTime();

        // Calculate the remaining time
        var distance = offerEndTime - now;

        // Calculate days, hours, minutes, and seconds
        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Display the countdown
        document.querySelectorAll(".days").forEach(function (element) {
            element.innerHTML = days;
        });
        document.querySelectorAll(".hours").forEach(function (element) {
            element.innerHTML = hours;
        });
        document.querySelectorAll(".minutes").forEach(function (element) {
            element.innerHTML = minutes;
        });
        document.querySelectorAll(".seconds").forEach(function (element) {
            element.innerHTML = seconds;
        });

        // If the countdown is over, display a message
        if (distance < 0) {
            clearInterval(x);
            document.querySelector(".countdown").innerHTML = "Offer has ended";
        }
    }, 1000);
</script>