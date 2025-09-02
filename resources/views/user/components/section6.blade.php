@php
    $banner = App\Models\Banner6::firstOrFail();
@endphp

<style>
    .banner-description ul {
        list-style-type: disc;
        margin-left: 20px;
    }
    .banner-description ol {
        list-style-type: decimal;
        margin-left: 20px;
    }
</style>

<section class="text-gray-600 body-font overflow-hidden">
    <h2 class="font-semibold text-[25px] md:text-[30px] text-center my-4">{{ $banner->main_heading }}</h2>
    <div class="container px-5 py-3 md:py-10 mx-auto">
        <div class="lg:w-4/5 mx-auto flex flex-wrap">
            <div class="lg:w-1/2 w-full">
                <img alt="yoga" class="object-cover object-center rounded" src="{{ asset($banner->thumbnail) }}">
            </div>

            <div class="lg:w-1/2 w-[95%] sm:w-[80%] mx-auto lg:pl-10 lg:py-6 mt-6 lg:mt-0 font-semibold leading-8 banner-description">
                {!! $banner->description !!}
            </div>
        </div>
    </div>
</section>
