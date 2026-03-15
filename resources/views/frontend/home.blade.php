<x-layout-site>
    <x-slot:title>
        Trang chủ của NNC Shop
    </x-slot:title>

    <x-slot:header>
        @if (!app()->runningInConsole())
            {{-- <link rel="stylesheet" href="{{ asset('css/layoutsite.css') }}"> --}}
        @endif
    </x-slot:header>

    <x-slot:footer>
        @if (!app()->runningInConsole())
            @vite(['resources/js/app.js'])

            <script>
                // Kéo số lượng
                function increaseCardQty(productId, type = '') {
                    const input = document.getElementById(`${type}cardQty${productId}`);
                    if (input) {
                        input.value = parseInt(input.value || 1) + 1;
                    }
                }

                function decreaseCardQty(productId, type = '') {
                    const input = document.getElementById(`${type}cardQty${productId}`);
                    if (input) {
                        input.value = Math.max(1, parseInt(input.value || 1) - 1);
                    }
                }

                function setBuyNowQty(productId, type = '') {
                    const input = document.getElementById(`${type}cardQty${productId}`);
                    if (input) {
                        input.setAttribute("name", "quantity");
                    }
                }

                // Kéo ngang bằng chuột + hỗ trợ cảm ứng vuốt
                function enableDragScroll(containerId) {
                    const slider = document.getElementById(containerId);
                    if (!slider) return;

                    let isDown = false;
                    let startX, scrollLeft;

                    slider.addEventListener("mousedown", (e) => {
                        isDown = true;
                        startX = e.pageX - slider.offsetLeft;
                        scrollLeft = slider.scrollLeft;
                    });

                    slider.addEventListener("mouseleave", () => {
                        isDown = false;
                    });

                    slider.addEventListener("mouseup", () => {
                        isDown = false;
                    });

                    slider.addEventListener("mousemove", (e) => {
                        if (!isDown) return;
                        e.preventDefault();
                        const x = e.pageX - slider.offsetLeft;
                        const walk = (x - startX) * 1.5;
                        slider.scrollLeft = scrollLeft - walk;
                    });

                    // Hỗ trợ cảm ứng vuốt ngang
                    let touchStartX = 0;
                    let touchScrollLeft = 0;

                    slider.addEventListener('touchstart', (e) => {
                        touchStartX = e.touches[0].clientX;
                        touchScrollLeft = slider.scrollLeft;
                    });

                    slider.addEventListener('touchmove', (e) => {
                        const touchX = e.touches[0].clientX;
                        const delta = touchX - touchStartX;
                        slider.scrollLeft = touchScrollLeft - delta;
                    });
                }

                document.addEventListener("DOMContentLoaded", function () {
                    // Giới hạn số lượng sản phẩm không được nhỏ hơn 1
                    document.querySelectorAll("input[id^='newcardQty'], input[id^='salecardQty']").forEach(function (input) {
                        input.addEventListener("input", function () {
                            this.value = Math.max(1, parseInt(this.value || 1));
                        });
                    });

                    // Kích hoạt scroll ngang
                    enableDragScroll("scrollContainerPromo");
                    enableDragScroll("scrollContainerNew");
                    enableDragScroll("scrollContainerPost"); // ✅ Kéo bài viết mới
                });
            </script>
        @endif
    </x-slot:footer>

    <div>
        @if (!app()->runningInConsole())
            @vite(['resources/css/app.css'])
        @endif

        <main>
            <!-- Phần slider/carousel -->
            <x-slider />
        </main>

        <div>
            <footer class="bg-gray-900 text-white py-8 px-4 mb-1">
                <x-product-new />
            </footer>

            <footer class="bg-gray-900 text-white py-8 px-4 mb-1">
                <x-product-sale />
            </footer>

            <footer class="bg-gray-900 text-white py-8 px-4 mb-1">
                <x-post-new />
            </footer>
        </div>
    </div>
</x-layout-site>
