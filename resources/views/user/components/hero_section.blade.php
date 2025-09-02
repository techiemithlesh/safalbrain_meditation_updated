@php
    use App\Models\Banner1;
    $hero_banner = Banner1::firstOrFail();
@endphp

<div class="w-full h-[800px] lg:h-[600px] flex bg-[{{ $hero_banner->bg_color ?? '#0097B2' }}] flex-col lg:flex-row justify-center items-center">
    <div class="w-full lg:w-[50%] h-screen flex flex-col py-8 md:py-0 md:justify-center text-center items-center gap-3">
        <div>
            <img src="{{ asset($hero_banner->image_path ?? 'frontend/./src//img/yoga.png') }}" alt="Image Icon" class="h-[100px] w-[100px]">
        </div>
        <div class="w-full">
            <h2 class="text-[40px] sm:text-[48px] font-bold text-white leading-[45px] mb-3">{{ $hero_banner->title ?? 'Life Changing Course' }}</h2>
            <p class="text-[22px] sm:text-[28px] font-medium text-white px-1 leading-8">{{ $hero_banner->subtitle ?? 'The Magic of Meditation' }}</p>
        </div>

        <div class="bg-black py-[10px] px-[24px] rounded-xl sm:rounded-full mt-8 w-[70%] sm:max-w-fit">
            <p class="text-white font-semibold leading-8">{{ $hero_banner->content ?? 'Content goes here' }}</p>
            <p class="text-[#D6742E] font-semibold">{{ $hero_banner->sub_content ?? '"सुपर मॅजिकल हॅप्पी मॉर्निंग कोर्स".' }}</p>
        </div>
    </div>

    <div class="w-full h-full lg:w-[40%] overflow-hidden">
        <img src="{{ asset($hero_banner->hero_image_path ?? 'frontend/./src//img/yogahero.webp') }}" class="w-full h-[450px] lg:h-full object-contain object-center" alt="Hero Image">
    </div>
</div>
