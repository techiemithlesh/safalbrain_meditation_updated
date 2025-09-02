@php

$banners = App\Models\Banner3::get()->where('status', 'active');

$headings = App\Models\MainHeading::whereIn('key', ['main_heading1', 'main_heading2', 'main_heading3'])->get()->keyBy('key');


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

<div class="px-5 py-[50px]">
    <div class=" text-[20px] sm:text-[25px] md:text-[30px] text-center font-semibold mb-6">
        {!! $headings['main_heading1']['value'] !!}
    </div>

    <div class="flex flex-col lg:flex-row gap-5 w-[95%] sm:w-[80%] lg:w-[100%] mx-auto">

        @foreach ($banners as $item)
        <div class="w-full lg:w-[32%] sm:mb-0 mb-6 bg-[#e7e6e6] rounded-xl">
            <div class="rounded-xl h-64 overflow-hidden">
                <img alt="content" class="object-cover object-center  h-full w-full"
                    src="{{ asset($item->thumbnail) }}">
            </div>
            <div class=" w-[75%] mx-auto my-10 font-semibold banner3 banner-description" >
                {!! $item->description !!}
            </div>
        </div>
        @endforeach



    </div>

    <div
        class="bg-[#C5C5C5] rounded-full text-center sm:w-[70%] md:w-[60%] lg:w-[55%] mx-auto py-[10px] px-[24px] mt-8 font-semibold text-[11px] sm:text-[14px] md:text-[16px]">
        {!! $headings['main_heading2']['value'] !!}</div>
</div>
