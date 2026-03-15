<div class="w-full max-w-[1500px] mx-auto mt-6 mb-6 overflow-hidden relative">
    <div class="w-full overflow-hidden relative">
        <!-- Carousel Container -->
        <div id="carousel" class="flex transition-transform duration-700 ease-in-out">
            <!-- Slide clone cuối -->
            <div class="min-w-full box-border relative">
                <img src="{{ asset('images/banners/slider-6.webp') }}" alt="Slide"
                    class="w-full h-auto aspect-[2/0] object-contain rounded-xl shadow-lg" />
                <div class="absolute bottom-5 left-5 bg-black bg-opacity-50 text-white px-4 py-2 rounded-lg">
                    Mô tả ảnh 5
                </div>
            </div>

            <!-- Slides chính -->
            @foreach ($banner_list as $banner_row)
                <div class="min-w-full box-border relative">
                    <img src="{{ asset('images/banners/' . $banner_row->image) }}" alt="{{ $banner_row->name }}"
                        class="w-full h-auto aspect-[2/0] object-contain rounded-xl shadow-lg" />
                    <div class="absolute bottom-5 left-5 bg-black bg-opacity-50 text-white px-4 py-2 rounded-lg">
                        {{ $banner_row->name }}
                    </div>
                </div>
            @endforeach

            <!-- Slide clone đầu -->
            <div class="min-w-full box-border relative">
                <img src="{{ asset('images/banners/slider-1.webp') }}" alt="Slide"
                    class="w-full h-auto aspect-[2/0] object-contain rounded-xl shadow-lg" />
                <div class="absolute bottom-5 left-5 bg-black bg-opacity-50 text-white px-4 py-2 rounded-lg">
                    Mô tả ảnh 1
                </div>
            </div>
        </div>

        <!-- Nút điều hướng -->
        <button onclick="prevSlide()"
            class="absolute top-1/2 left-2 -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-80 text-white p-3 rounded-full z-10">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button onclick="nextSlide()"
            class="absolute top-1/2 right-2 -translate-y-1/2 bg-black bg-opacity-50 hover:bg-opacity-80 text-white p-3 rounded-full z-10">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- Dots -->
        <div id="dots" class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-2 z-10">
            @for ($i = 0; $i < 6; $i++)
                <button onclick="goToSlide({{ $i + 1 }})"
                    class="w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-80 transition-all duration-300"></button>
            @endfor
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        const carousel = document.getElementById('carousel');
        const dots = document.querySelectorAll('#dots button');
        const totalSlides = 6 + 2; // 6 slides chính + 2 clone
        let index = 1;
        let slideWidth = carousel.querySelector('div').offsetWidth;

        function updateCarousel(skipTransition = false) {
            if (skipTransition) {
                carousel.style.transition = 'none';
            } else {
                carousel.style.transition = 'transform 0.7s ease-in-out';
            }
            carousel.style.transform = `translateX(-${index * slideWidth}px)`;
            updateDots();
        }

        function updateDots() {
            dots.forEach(dot => dot.classList.remove('bg-white', 'scale-125'));
            const current = index === 0 ? dots.length - 1 : index === totalSlides - 1 ? 0 : index - 1;
            dots[current].classList.add('bg-white', 'scale-125');
        }

        function nextSlide() {
            index++;
            updateCarousel();
            if (index === totalSlides - 1) {
                setTimeout(() => {
                    index = 1;
                    updateCarousel(true);
                }, 700);
            }
        }

        function prevSlide() {
            index--;
            updateCarousel();
            if (index === 0) {
                setTimeout(() => {
                    index = totalSlides - 2;
                    updateCarousel(true);
                }, 700);
            }
        }

        function goToSlide(i) {
            index = i;
            updateCarousel();
        }

        function autoSlide() {
            setInterval(() => {
                nextSlide();
            }, 4000);
        }

        window.addEventListener('resize', () => {
            slideWidth = carousel.querySelector('div').offsetWidth;
            updateCarousel(true);
        });

        updateCarousel(true);
        autoSlide();
    </script>
</div>
