<section class="my-5">
    <h2 class="text-[25px] sm:text-[34px] text-center mb-5 font-bold px-1">What do our participants say</h2>
    <div class="w-[80%] mx-auto flex flex-col lg:flex-row gap-5">
        @php
            $videoItems = App\Models\Testimonial::whereNotNull('video_link')->get();
        @endphp

        @foreach ($videoItems as $index => $videoItem)
            <div class="w-full lg:w-[45%] bg-[#e7e6e6] h-[300px] rounded-3xl relative">
                <div class="rounded-3xl overflow-hidden w-full h-full">
                    <iframe id="video{{ $index + 1 }}" class="w-full h-full rounded-3xl"
                        src="{{ str_replace('watch?v=', 'embed/', $videoItem->video_link) }}" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section id="Testimonials">
    <div class="mx-auto  px-4 py-12 sm:px-6 lg:me-0 lg:py-16 lg:pe-0 lg:ps-8 xl:py-24">


        <div class="mt-8 flex gap-4 lg:mt-0">
            <button aria-label="Previous slide" id="keen-slider-previous"
                class="rounded-full border border-rose-600 p-3 text-rose-600 transition hover:bg-rose-600 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-5 rtl:rotate-180">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </button>

            <button aria-label="Next slide" id="keen-slider-next"
                class="rounded-full border border-rose-600 p-3 text-rose-600 transition hover:bg-rose-600 hover:text-white">
                <svg class="size-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                </svg>
            </button>
        </div>

        <div class="-mx-6 mt-8 lg:col-span-2 lg:mx-0 px-4">
            <div id="keen-slider" class="keen-slider">
                @php
                $testimonialItems = App\Models\Testimonial::whereNull('video_link')->get();
                @endphp

                @foreach ($testimonialItems as $item)
                <div class="keen-slider__slide rounded-md">
                    <div className="">
                        <div class="bg-[#f3f2f2] p-8 w-full rounded-xl">
                            <p class=" font-semibold"> {{ $item->name }}</p>
                            <div class="flex items-center justify-between">
                                <p class="font-medium"> {{ $item->feedback }}</p>
                                <img class="inline-block flex-shrink-0 size-[62px] rounded-full"
                                src="{{ asset($item->photo) }}"
                                alt="Image Description"></div>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </div>
</section>
