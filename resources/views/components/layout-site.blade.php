<html>
<script src="https://cdn.tailwindcss.com"></script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
<script src="{{ asset('asset/js/jquery-3.7.1.js') }}"></script>
<link href="https://fonts.googleapis.com/css2?family=Orbitron&family=Roboto&display=swap" rel="stylesheet" />
<style>
    body {
        font-family: "Roboto", sans-serif;
    }

    .font-orbitron {
        font-family: "Orbitron", sans-serif;
    }
</style>

<style>
    li.group {
        position: relative;
    }

    li.group>ul {
        position: absolute;
        top: 100%;
        left: 0;
        margin-top: 0;

        /* Ẩn mặc định */
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);

        /* Hiệu ứng trượt mượt */
        transition: opacity 200ms ease, transform 200ms ease;
        z-index: 50;
    }

    li.group:hover>ul {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    /* KHÔNG thêm transition cho các item con */
    li.group>ul>li a {
        transition: none !important;
    }

    ul.main-menu {
        height: 2.5rem;
        padding: 0.25rem 0;
    }
</style>
<style>
    .product-card {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
</style>



<head>
    <title>{{ $title ?? 'Tiêu đề mặc định' }}</title>
    {{-- @vite('resources/css/app.css') --}}
    {{-- Gọi CSS nếu có --}}
    {{ $header ?? '' }}
</head>

<body>

    <header>

        <body class="bg-white">
            <!-- Top black bar with logo, search, and icons -->
            <header class="bg-red-600 text-white">
                <div class="max-w-[1280px] mx-auto flex items-center justify-between px-4 py-2">
                    <!-- Logo -->
                    <div class="font-orbitron text-[22px] font-semibold select-none">
                        NNC Phone
                    </div>
                    <!-- Search bar -->
                    <form action="{{ route('products.search') }}" method="GET"
                        class="flex items-center bg-white border border-gray-300 rounded-full overflow-hidden w-full max-w-[400px] ml-6">

                        <input type="text" name="query" placeholder="Tìm sản phẩm..." aria-label="Search products"
                            class="flex-1 text-sm px-4 py-[6px] text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                        <button type="submit" aria-label="Search"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-[6px] flex items-center justify-center">
                            <i class="fas fa-search text-sm"></i>
                        </button>
                    </form>

                    <!-- Right icons and info -->
                    <div class="flex items-center space-x-6 text-[12px] select-none ml-6">
                        <div class="flex items-center space-x-1 cursor-pointer">
                            <i class="fas fa-map-marker-alt text-[16px]"></i>
                            <div>
                                <div>Hệ thống cửa hàng</div>
                                <div class="font-semibold">7 cửa hàng</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-1 cursor-pointer">
                            <i class="fas fa-phone-alt text-[16px]"></i>
                            <div>
                                <div>Gọi mua hàng</div>
                                <div class="font-semibold">1900 6750</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-1 cursor-pointer">
                            <i class="fas fa-user-circle text-[16px]"></i>
                            <div>
                                <div>Thông tin</div>
                                <div class="font-semibold">Tài khoản</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-1 cursor-pointer relative">
                            <a href="{{ route('frontend.cart.index') }}">
                                <i class="fas fa-shopping-cart text-[16px]"></i>
                                <div>Giỏ hàng</div>
                                <div
                                    class="absolute -top-1 -right-3 bg-[#222222] text-white rounded-full text-[10px] font-bold w-4 h-4 flex items-center justify-center">
                                    0
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Navigation menu -->
                <nav class="bg-[#222222] text-white text-[16px] select-none">
                    <div class="max-w-[1280px] mx-auto flex justify-center space-x-6 px-4 py-2 font-semibold">
                        <x-main-menu />

                        {{-- <a href="{{ route('view.home') }}" class="hover:text-red-600" href="#">Trang chủ</a>
                  <a class="hover:text-red-600" href="#">Giới thiệu</a>
                  <a href="{{ route('view.product') }}" class="hover:text-red-600" href="#">Sản Phẩm</a>
                  <a class="hover:text-red-600" href="#">iPhone <i class="fas fa-caret-down text-[10px]"></i></a>
                  <a class="hover:text-red-600" href="#">iPad <i class="fas fa-caret-down text-[10px]"></i></a>
                  <a class="hover:text-red-600" href="#">Macbook - iMac <i class="fas fa-caret-down text-[10px]"></i></a>                    
                  <a class="hover:text-red-600" href="#">Apple watch</a>
                  <a class="hover:text-red-600" href="#">Airpods</a>
                  <a class="hover:text-red-600" href="#">Phụ kiện</a>
                  <a class="hover:text-red-600" href="#">Chính sách</a>
                  <a class="hover:text-red-600" href="#">Tin tức</a>
                  <a href="{{ route('view.contact') }}" class="hover:text-red-600" href="#">Liên hệ</a> --}}
                    </div>
                </nav>
            </header>

            <main>
                {{ $slot }}
            </main>

            <header>
                <footer class="bg-black text-white py-10">
                    <div class="container mx-auto px-4">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                            <div>
                                <h2 class="text-2xl font-bold mb-4">NNC Phone</h2>
                                <p>
                                    Hệ thống cửa hàng Sudes Phone chuyên bán lẻ điện thoại, máy tính laptop, smartwatch,
                                    smarthome, phụ kiện chính hãng - Giá tốt, giao miễn phí.
                                </p>
                                <p class="mt-4">Địa chỉ: 70 Lữ Gia, Phường 15, Quận 11, Tp.HCM</p>
                                <p>Điện thoại: 1900 6750</p>
                                <p>Email: <a href="mailto:support@nnc.vn" class="text-blue-400">support@nnc.vn</a></p>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold mb-2">CHÍNH SÁCH</h3>
                                <ul>
                                    <li><a href="#" class="hover:underline">Chính sách mua hàng</a></li>
                                    <li><a href="#" class="hover:underline">Chính sách đổi trả</a></li>
                                    <li><a href="#" class="hover:underline">Chính sách vận chuyển</a></li>
                                    <li><a href="#" class="hover:underline">Chính sách bảo mật</a></li>
                                    <li><a href="#" class="hover:underline">Cam kết cửa hàng</a></li>
                                </ul>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold mb-2">HƯỚNG DẪN</h3>
                                <ul>
                                    <li><a href="#" class="hover:underline">Hướng dẫn mua hàng</a></li>
                                    <li><a href="#" class="hover:underline">Hướng dẫn đổi trả</a></li>
                                    <li><a href="#" class="hover:underline">Hướng dẫn chuyển khoản</a></li>
                                    <li><a href="#" class="hover:underline">Hướng dẫn trả góp</a></li>
                                    <li><a href="#" class="hover:underline">Hướng dẫn hoàn hàng</a></li>
                                </ul>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold mb-2">KẾT NỐI VỚI CHÚNG TÔI</h3>
                                <div class="flex space-x-4">
                                    <a href="#"><img src="images/facebook-icon.png" alt="Facebook"
                                            class="h-8" /></a>
                                    <a href="#"><img src="images/instagram-icon.png" alt="Instagram"
                                            class="h-8" /></a>
                                    <a href="#"><img src="images/lazada-icon.png" alt="Lazada"
                                            class="h-8" /></a>
                                    <a href="#"><img src="images/tiktok-icon.png" alt="TikTok"
                                            class="h-8" /></a>
                                </div>
                                <h3 class="text-lg font-semibold mt-4">HỖ TRỢ THANH TOÁN</h3>
                                <div class="flex space-x-4">
                                    <img src="images/applepay-icon.png" alt="ApplePay" class="h-8" />
                                    <img src="images/zalopay-icon.png" alt="ZaloPay" class="h-8" />
                                    <img src="images/vnpay-icon.png" alt="VNPay" class="h-8" />
                                    <img src="images/viettelpay-icon.png" alt="Moca" class="h-8" />
                                </div>
                            </div>
                        </div>
                        <div class="text-center text-sm mt-8">
                            <p>&copy; 2025 NNC Phone. All rights reserved.</p>
                        </div>
                    </div>
                </footer>

            </header>
            {{-- Gọi JS nếu có --}}
            {{ $footer ?? '' }}
        </body>

</html>
