@php
    $banner = App\Models\Banner7::firstOrFail();
@endphp

<div class=" bg-[{{ $banner->bg_color }}] py-8 px-2">
    <div class=" rounded-full bg-[{{ $banner->box_bg_color }}] text-[{{$banner->box_txt_color  }}] py-[10px] px-[20px]  md:w-[50%] xl:w-[38%]
        mx-auto text-center ">
        {{-- <p class="text-[#D6742E] font-semibold text-[14px] md:text-[16px]"></p> --}}
        {!! $banner->desc1 !!}
    </div>

    <div class=" flex justify-around w-[80%] xl:w-[60%] mx-auto mt-4 gap-5 flex-col md:flex-row items-center">
        <div class="w-[300px] text-center text-[{{ $banner->desc_txt_color }}]">
            {!! $banner->desc2 !!}
        </div>
        <div class="w-[300px] text-center text-[{{ $banner->desc_txt_color }}]">
            {!! $banner->desc3 !!}
        </div>
    </div>
</div>
