<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://cdn.jsdelivr.net/npm/keen-slider@6.8.6/keen-slider.min.css" rel="stylesheet" />
    @yield('title')

    <script src="https://cdn.tailwindcss.com"></script>
    {{-- JQUERY --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!--google search console-->
    <meta name="google-site-verification" content="Qo95nilGYSRw_aRolm91y6MPY2JghFB6qd8NP6Q5nXg" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        clifford: '#da373d',
                    },

                }
            }
        }
    </script>
    <!-- Meta Pixel Code -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1457505111817920');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=1457505111817920&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->
</head>

<body>


    <!-- hero section start -->

    @include('user.layout.header')

    @yield('content')
<!-- 
    <button id="scrollButton" onclick="location.href='{{ route('payment.form') }}'"
        class="fixed bottom-4 right-4 bg-clifford text-white py-2 px-4 rounded-full hidden">
        Register Now
    </button> -->

    @if(is_payment_enable())
        <button id="scrollButton" onclick="location.href='{{ route('payment.form') }}'"
            class="fixed bottom-4 right-4 bg-clifford text-white py-2 px-4 rounded-full hidden">
            Register Now
        </button>
    @else
        <a id="scrollButton" href="{{ route('registration.form') }}"
            class="fixed bottom-4 right-4 bg-clifford text-white py-2 px-4 rounded-full hidden">
             Register Now Free
        </a>
    @endif


    @include('user.components.success_modal');

    <!-- footer start  -->
    @include('user.layout.footer')
    <!-- footer end -->

    <script type="module">
        import KeenSlider from 'https://cdn.jsdelivr.net/npm/keen-slider@6.8.6/+esm'

        const keenSlider = new KeenSlider(
            '#keen-slider', {
            loop: true,
            slides: {
                origin: 'center',
                perView: 1.25,
                spacing: 16,
            },
            breakpoints: {
                '(min-width: 1024px)': {
                    slides: {
                        origin: 'auto',
                        perView: 2.5,
                        spacing: 32,
                    },
                },
            },
        },
            []
        )

        const keenSliderPrevious = document.getElementById('keen-slider-previous')
        const keenSliderNext = document.getElementById('keen-slider-next')

        keenSliderPrevious.addEventListener('click', () => keenSlider.prev())
        keenSliderNext.addEventListener('click', () => keenSlider.next())


        function playVideo(videoId) {
            let videoElement = document.getElementById("video" + videoId);
            if (videoElement.paused) {
                videoElement.play();
            } else {
                videoElement.pause();
            }
        }


        // Scroll detection script
        window.addEventListener('scroll', function () {
            var scrollButton = document.getElementById('scrollButton');
            if (window.scrollY > 200) { // Adjust scroll value as needed
                scrollButton.classList.remove('hidden');
                scrollButton.classList.add('block');
            } else {
                scrollButton.classList.remove('block');
                scrollButton.classList.add('hidden');
            }
        });



    </script>


</body>


</html>