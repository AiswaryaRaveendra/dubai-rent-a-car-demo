<section class="relative">
   <div class="swiper heroSwiper h-[600px] lg:h-[650px]">

        <div class="swiper-wrapper">

            {{-- Slide 1 --}}
            <div class="swiper-slide relative">
                <img src="{{ asset('images/slider/ferrari.jpg') }}"
                      class="w-full h-full object-cover object-center">


                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <div class="text-center text-white max-w-3xl">
                        <p class="text-sm uppercase">Best performance sport cars</p>
                        <h1 class="text-4xl font-bold mt-2">
                            Ferrari for rent in Dubai
                        </h1>
                        <span class="inline-block bg-red-600 px-4 py-1 rounded-full mt-3">
                            from 1800 AED
                        </span>
                        <div class="mt-6">
                            <button class="bg-red-600 px-6 py-3 rounded-full font-semibold">
                                Book Now →
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 2 --}}
            <div class="swiper-slide relative">
                <img src="{{ asset('images/slider/lamborghini.jpg') }}"
                     class="w-full h-full object-cover">

                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <div class="text-center text-white max-w-3xl">
                        <p class="text-sm uppercase">Luxury Supercars</p>
                        <h1 class="text-4xl font-bold mt-2">
                            Lamborghini Huracan for rent
                        </h1>
                        <span class="inline-block bg-red-600 px-4 py-1 rounded-full mt-3">
                            from 2000 AED
                        </span>
                        <div class="mt-6">
                            <button class="bg-red-600 px-6 py-3 rounded-full font-semibold">
                                Book Now →
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 3 --}}
            <div class="swiper-slide relative">
                <img src="{{ asset('images/slider/porsche.jpg') }}"
                     class="w-full h-full object-cover">

                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <div class="text-center text-white max-w-3xl">
                        <p class="text-sm uppercase">Premium Sports Cars</p>
                        <h1 class="text-4xl font-bold mt-2">
                            Porsche 911 rental in Dubai
                        </h1>
                        <span class="inline-block bg-red-600 px-4 py-1 rounded-full mt-3">
                            from 1500 AED
                        </span>
                        <div class="mt-6">
                            <button class="bg-red-600 px-6 py-3 rounded-full font-semibold">
                                Book Now →
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Pagination -->
        <div class="swiper-pagination"></div>

        <!-- Navigation -->
        <div class="swiper-button-next text-white"></div>
        <div class="swiper-button-prev text-white"></div>

    </div>
</section>
