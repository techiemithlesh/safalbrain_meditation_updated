@php
    $bannerDescriptions = App\Models\Banner4Description::all();
@endphp

<div class="bg-[#0097B2] p-4">
        <div class="flex flex-col grid-cols-9 p-2 mx-auto md:grid my-16 ml-3">

            @foreach ($bannerDescriptions as $key => $item)
            <div class="flex md:contents flex-row-reverse">
                <div
                    class="relative top-[-50px] p-4 my-6 ml-3 text-gray-800 bg-white rounded-3xl col-start-1 col-end-5 mr-auto md:mr-0 md:ml-auto w-[178px]">

                    {!! $item->description !!}
                    <div
                        class="w-0 h-0 absolute md:left-[178px] right-[178px]  top-[40%] rotate-180 md:rotate-0
                            border-t-[10px] border-t-transparent
                            border-l-[20px] border-l-white
                            border-b-[10px] border-b-transparent">
                    </div>

                </div>

                <div class="relative col-start-5 col-end-6 mr-7 md:mx-auto">
                    <div class="flex items-center justify-center w-6 h-full">
                        <div class="w-1 h-full bg-indigo-300 rounded-t-full bg-gradient-to-b from-indigo-400 to-indigo-300">
                        </div>
                    </div>
                    <div
                        class="absolute w-[70px] h-[70px] -mt-3 bg-white border-4 rounded-full top-0 right-[-22px] flex justify-center items-center ">
                        <p>Day {{$key + 1 }}</p>
                    </div>
                </div>
            </div>
            @endforeach



            {{-- <div class="flex md:contents">
                <div class="relative col-start-5 col-end-6 mr-7 md:mx-auto">
                    <div class="flex items-center justify-center w-6 h-full">
                        <div class="w-1 h-full bg-indigo-300"></div>
                    </div>
                    <div
                        class="absolute w-[70px] h-[70px] -mt-3 bg-white border-4 rounded-full top-0 right-[-22px] flex justify-center items-center ">
                        <p>Day 2</p>
                    </div>
                </div>
                <div
                    class="relative top-[-50px] p-4 my-6 text-gray-800 bg-white ml-3 md:ml-0 rounded-3xl col-start-6 col-end-10 mr-auto w-[178px]">
                    <p class="mt-2 leading-6 font-medium">जीवनाचे 7 आधारस्तंभ (Guided meditation मन शांत करण्यासाठी)</p>
                    <div
                        class="w-0 h-0 absolute top-[40%] left-[-20px]
                          border-t-[10px] border-t-transparent
                          border-r-[20px] border-r-white
                          border-b-[10px] border-b-transparent">
                    </div>
                </div>
            </div>

            <div class="flex md:contents flex-row-reverse">
                <div
                    class="relative top-[-50px] p-4 my-6 ml-3 text-gray-800 bg-white rounded-3xl col-start-1 col-end-5 mr-auto md:mr-0 md:ml-auto w-[178px]">
                    <p class="mt-2 leading-6 font-medium">जीवनाचे 7 आधारस्तंभ (Guided meditation मन शांत करण्यासाठी)</p>
                    <div
                        class="w-0 h-0 absolute md:left-[178px] right-[178px]  top-[40%] rotate-180 md:rotate-0
                          border-t-[10px] border-t-transparent
                          border-l-[20px] border-l-white
                          border-b-[10px] border-b-transparent">
                    </div>

                </div>
                <div class="relative col-start-5 col-end-6 mr-7 md:mx-auto">
                    <div class="flex items-center justify-center w-6 h-full">
                        <div
                            class="w-1 h-full bg-indigo-300 rounded-t-full bg-gradient-to-b from-indigo-400 to-indigo-300">
                        </div>
                    </div>
                    <div
                        class="absolute w-[70px] h-[70px] -mt-3 bg-white border-4 rounded-full top-0 right-[-22px] flex justify-center items-center ">
                        <p>Day 3</p>

                    </div>
                </div>
            </div>

            <div class="flex md:contents">
                <div class="relative col-start-5 col-end-6 mr-7 md:mx-auto">
                    <div class="flex items-center justify-center w-6 h-full">
                        <div class="w-1 h-full bg-indigo-300"></div>
                    </div>
                    <div
                        class="absolute w-[70px] h-[70px] -mt-3 bg-white border-4 rounded-full top-0 right-[-22px] flex justify-center items-center ">
                        <p>Day 4</p>
                    </div>
                </div>
                <div
                    class="relative top-[-50px] p-4 my-6 ml-3 text-gray-800 bg-white rounded-3xl col-start-6 col-end-10 mr-auto w-[178px]">
                    <p class="mt-2 leading-6 font-medium">जीवनाचे 7 आधारस्तंभ (Guided meditation मन शांत करण्यासाठी)</p>
                    <div
                        class="w-0 h-0 absolute top-[40%]  left-[-20px]
                          border-t-[10px] border-t-transparent
                          border-r-[20px] border-r-white
                          border-b-[10px] border-b-transparent">
                    </div>
                </div>
            </div>

            <div class="flex md:contents flex-row-reverse">
                <div
                    class="relative top-[-50px] p-4 my-6 ml-3 text-gray-800 bg-white rounded-3xl col-start-1 col-end-5 mr-auto md:mr-0 md:ml-auto w-[178px]">
                    <p class="mt-2 leading-6 font-medium">जीवनाचे 7 आधारस्तंभ (Guided meditation मन शांत करण्यासाठी)</p>
                    <div
                        class="w-0 h-0 absolute md:left-[178px] right-[178px]  top-[40%] rotate-180 md:rotate-0
                           border-t-[10px] border-t-transparent
                           border-l-[20px] border-l-white
                           border-b-[10px] border-b-transparent">
                    </div>

                </div>
                <div class="relative col-start-5 col-end-6 mr-7 md:mx-auto">
                    <div class="flex items-center justify-center w-6 h-full">
                        <div
                            class=" w-0 h-full bg-indigo-300 rounded-t-full bg-gradient-to-b from-indigo-400 to-indigo-300">
                        </div>
                    </div>
                    <div
                        class="absolute w-[70px] h-[70px] -mt-3 bg-white border-4 rounded-full top-0 right-[-22px] flex justify-center items-center ">
                        <p>Day 5</p>

                    </div>
                </div>
            </div> --}}

        </div>
    </div>
