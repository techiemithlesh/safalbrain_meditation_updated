@php

$banners = App\Models\Banner8::get()->where('status', 'active');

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

<div class="flex flex-wrap justify-around gap-5 lg:w-[70%] xl:w-[60%] mx-auto">

     @foreach ($banners as $item)
     <div class=" md:w-[45%] sm:mb-0 mb-6 bg-[#e7e6e6] rounded-xl">
        <div class="rounded-xl h-64 overflow-hidden">
            <img alt="content" class="object-cover object-center  h-full w-full"
                src="{{ asset($item->thumbnail) }}">
        </div>
        <div class=" w-[90%] ml-5 my-5 banner-description">
            {!! $item->description !!}
        </div>
    </div>
     @endforeach


</div>
