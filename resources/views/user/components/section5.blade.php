@php
    $banner = App\Models\Banner5::firstOrFail();
@endphp

<div class=" bg-[{{ $banner->bg_color }}] py-8">
    <div class=" rounded-full bg-[{{ $banner->box_bg_color }}] py-[10px] px-[20px] w-[200px] mx-auto text-center "
        style="color: {{ $banner->box_txt_color }}">
        {!! $banner->desc1 !!}
    </div>

    <div class=" flex justify-around w-[80%] xl:w-[60%] mx-auto mt-4 gap-5 flex-col md:flex-row items-center">
        <div class="w-[300px]" style="color: {{ $banner->desc_txt_color }}">
            {!! $banner->desc2 !!}
        </div>
        <div class="w-[300px]" style="color: {{ $banner->desc_txt_color }}">
            {!! $banner->desc3 !!}
        </div>
    </div>
</div>
