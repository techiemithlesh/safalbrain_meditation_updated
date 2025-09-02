@extends('user.layout.master')

@section('title')
    <title>Mediation - Safalbrain.com</title>
@endsection


@section('content')
    {{-- GLOBAL MAIN HEADING --}}

    @php
        $headings = App\Models\MainHeading::whereIn('key', ['main_heading1', 'main_heading2', 'main_heading3', 'main_heading4'])->get()->keyBy('key');
    @endphp

    @include('user.components.hero_section')

    <!-- hero section end -->


    <!-- register section start -->
    @include('user.components.register_section')
    <!-- register section end-->


    <!-- law of attraction start -->

    @include('user.components.section3')
    <!-- law of attraction end -->

    <!-- timelane start -->

    @include('user.components.section4')

    <!-- timelane end -->

    <!-- yoga start -->
    <div>

        <!-- yoga upper part -->

        @include('user.components.section5')


        <!-- yoga mid part -->

        @include('user.components.section6')
        <!-- yoga bottom part -->

       @include('user.components.section7')
    </div>
    <!-- yoga end -->

    <!-- focus card section start -->

    <div class="px-5 py-[50px]">
        <div class=" rounded-full  bg-[#e7e6e6] py-[10px] px-[20px]  md:w-[50%] xl:w-[38%] mx-auto text-center mb-[50px]">
            <div class="text-[#D6742E] font-semibold text-[14px] md:text-[16px]"> {!! $headings['main_heading3']['value'] !!}</div>
        </div>

       @include('user.components.section8')


    </div>
    <!-- focus card section end -->

    <!-- free bonus start -->
    <div class="px-5 py-[50px] bg-[#212121] text-white">
        <div class="text-[30px] text-center font-semibold mb-6">
            {!! $headings['main_heading4']['value'] !!}
        </div>

        <div class="flex gap-5 flex-col lg:flex-row w-[90%] md:w-[80%] mx-auto">
            @php
                $bonuses = App\Models\Bonus::get();
            @endphp

            @foreach ($bonuses as $bonus)
                <div class=" w-full lg:w-[32%] sm:mb-0 mb-6 bg-[#404040] rounded-xl">
                    <div class="rounded-xl h-64 overflow-hidden">
                        <img alt="content" class="object-cover object-center  h-full w-full"
                            src="{{ asset($bonus->img) }}">
                    </div>
                    <div class="my-3 ml-3">
                        <h2 class=" text-[24px] font-semibold">{{ $bonus->title }}</h2>
                        <p class=" text-[14px]">{{ $bonus->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- free bonus end -->


    <!-- participants section start -->

   @include('user.components.testimonial')

    <!-- participants section end -->

    <!-- mentor box start -->
    <section class="bg-[#0097B2] py-16 text-white">
        @php
            $mentor = App\Models\Mentor::firstOrFail();
        @endphp
        @if ($mentor)
            <div class="flex gap-5 w-[80%] mx-auto flex-col md:flex-row">
                <div class="w-[100%] md:w-[30%] h-[300px] bg-[#e7e6e6] rounded-3xl overflow-hidden">
                    @if ($mentor->mentor_img)
                        <div class="flex w-full h-full">
                        <img src="{{ asset($mentor->mentor_img) }}" alt="{{ $mentor->mentor_name }}" class="h-full w-full">
                        </div>
                    @else
                        <div class="h-full w-full flex items-center justify-center">
                            <span class="text-gray-500">No Image Available</span>
                        </div>
                    @endif
                </div>
                <div class="w-[100%] md:w-[65%] xl:w-[45%] px-4">
                    <h2 class="font-semibold text-[26px] mb-2">{{ $mentor->main_heading }}</h2>
                    <p>{{ $mentor->mentor_name }}</p>
                    <div>{!! $mentor->description !!}</div>
                </div>
            </div>
        @endif
    </section>

    <!-- mentor box start -->

    <!-- workshop session start -->
    @include('user.components.register_section')
    <!-- workshop session start -->
@endsection
