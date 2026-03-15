<x-layout-site>
    <x-slot:title>
        Chi tiet sản phẩm: {{ $product['name'] }}
    </x-slot:title>
    <x-slot:header>
        <link rel="stylesheet" href="{{ asset('css/layoutsite.css') }}">
    </x-slot:header>
    <x-slot:footer>
        <script>
            const qtyInput = document.getElementById('productQty');
            const buyNowInput = document.getElementById('buyNowQty');
            const buyNowForm = document.getElementById('buyNowForm');

            function increaseQty() {
                qtyInput.value = parseInt(qtyInput.value) + 1;
                buyNowInput.value = qtyInput.value;
            }

            function decreaseQty() {
                if (parseInt(qtyInput.value) > 1) {
                    qtyInput.value = parseInt(qtyInput.value) - 1;
                    buyNowInput.value = qtyInput.value;
                }
            }

            qtyInput.addEventListener('input', () => {
                if (qtyInput.value < 1) qtyInput.value = 1;
                buyNowInput.value = qtyInput.value;
            });

            // 👉 Đảm bảo đồng bộ khi form được submit
            buyNowForm.addEventListener('submit', function() {
                buyNowInput.value = qtyInput.value;
            });
        </script>
    </x-slot:footer>

    <div>
        <title>{{ $product['name'] }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <div class="max-w-7xl mx-auto p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white rounded-xl shadow-lg p-6">

                {{-- Hình ảnh sản phẩm --}}
                <div>
                    <img src="{{ asset('images/products/' . $product->thumbnail) }}" alt="{{ $product->name }}"
                        class="w-full h-96 object-contain rounded-xl border" />
                    {{-- Ảnh phụ (nếu có) --}}
                    <div class="flex gap-2 mt-3 overflow-x-auto scrollbar-hide">
                        @foreach ($product->gallery ?? [] as $img)
                            <img src="{{ asset('images/products/' . $img) }}"
                                class="w-20 h-20 object-cover rounded-md border cursor-pointer hover:scale-105 transition" />
                        @endforeach
                    </div>
                </div>

                {{-- Thông tin sản phẩm --}}
                <div class="flex flex-col justify-between space-y-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">{{ $product->name }}</h1>

                        {{-- Sao đánh giá --}}
                        <div class="flex items-center mt-2 space-x-1">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.975a1 1 0 00.95.69h4.178c.969 0 1.371 1.24.588 1.81l-3.388 2.46a1 1 0 00-.364 1.118l1.286 3.975c.3.921-.755 1.688-1.538 1.118l-3.388-2.46a1 1 0 00-1.175 0l-3.388 2.46c-.783.57-1.838-.197-1.538-1.118l1.286-3.975a1 1 0 00-.364-1.118L2.45 9.402c-.783-.57-.38-1.81.588-1.81h4.178a1 1 0 00.95-.69l1.286-3.975z" />
                                </svg>
                            @endfor
                            <span class="text-sm text-gray-600 ml-2">(24 đánh giá)</span>
                        </div>

                        {{-- Giá bán --}}
                        <div class="mt-4">
                            <div class="text-2xl font-bold text-red-600">
                                {{ number_format($product->price_sale, 0, ',', '.') }}đ
                            </div>
                            <div class="line-through text-gray-500 text-sm">
                                {{ number_format($product->price_buy, 0, ',', '.') }}đ
                            </div>
                            <div class="text-xs text-red-500 mt-1">
                                Smember giảm thêm {{ number_format(127000, 0, ',', '.') }}đ
                            </div>
                        </div>

                        {{-- Thông số kỹ thuật --}}
                        <div class="grid grid-cols-2 gap-2 mt-4 text-sm">
                            <div class="bg-gray-100 p-2 rounded-md">Màn hình: 6.1 inches</div>
                            <div class="bg-gray-100 p-2 rounded-md">RAM: 6 GB</div>
                            <div class="bg-gray-100 p-2 rounded-md">Bộ nhớ: 128 GB</div>
                            <div class="bg-gray-100 p-2 rounded-md">Pin: 4300mAh</div>
                        </div>

                        {{-- Trạng thái --}}
                        @if ($product->qty == 0)
                            <div class="mt-4 text-sm text-red-600 font-semibold">⚠️ HẾT HÀNG</div>
                        @else
                            <div class="mt-4 text-sm text-green-600 font-semibold">✅ Còn hàng</div>
                        @endif
                    </div>

                    {{-- Nút hành động + Bộ chọn số lượng --}}
                    <div class="mt-6">
                        {{-- Bộ chọn số lượng --}}
                        <div class="flex items-center justify-start gap-3 mb-4">
                            <label for="productQty" class="text-sm font-medium text-gray-700">Số lượng:</label>
                            <div class="flex items-center gap-1 border border-gray-300 rounded-lg px-2 py-1">
                                <button type="button" onclick="decreaseQty()"
                                    class="w-8 h-8 flex items-center justify-center text-xl font-bold text-gray-600 hover:text-black">−</button>
                                <input id="productQty" type="number" name="quantity" value="1" min="1"
                                    class="w-12 text-center border-none focus:outline-none text-base" />
                                <button type="button" onclick="increaseQty()"
                                    class="w-8 h-8 flex items-center justify-center text-xl font-bold text-gray-600 hover:text-black">+</button>
                            </div>
                        </div>

                        {{-- Hai nút hành động --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            {{-- Thêm vào giỏ --}}
                            <form method="POST" action="{{ route('frontend.cart.add', $product->id) }}">
                                @csrf
                                <input type="hidden" name="quantity"
                                    :value="document.getElementById('productQty')?.value || 1">
                                <button type="submit"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-semibold shadow transition text-sm">
                                    🛒 Thêm vào giỏ
                                </button>
                            </form>

                            {{-- Mua ngay --}}
                            <form id="buyNowForm" method="POST"
                                action="{{ route('frontend.cart.buynow', $product->id) }}">
                                @csrf
                                <input type="hidden" name="quantity" id="buyNowQty" value="1" />
                                <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold shadow transition text-sm">
                                    ⚡ Mua ngay
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

            {{-- Mô tả chi tiết --}}
            <div class="mt-8 bg-white p-6 rounded-xl shadow-md">
                <h2 class="text-lg font-semibold text-gray-800 mb-2">Mô tả sản phẩm</h2>
                <div class="text-sm text-gray-700 leading-relaxed">
                    {!! nl2br(e($product->content)) !!}
                </div>
            </div>
            {{-- Sản phẩm liên quan --}}
            @if ($related_products->count() > 0)
                <div class="mt-10">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">📦 Sản phẩm liên quan</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach ($related_products as $item)
                            @if (!empty($item->slug))
                                <a href="{{ route('site.product_detail', $item->slug) }}"
                                    class="group border rounded-xl bg-white p-3 shadow-sm hover:shadow-md transition">

                                    <img src="{{ asset('images/products/' . $item->thumbnail) }}"
                                        alt="{{ $item->name }}"
                                        class="w-full h-40 object-contain rounded-md mb-2 group-hover:scale-105 transition" />

                                    <div class="text-sm font-semibold text-gray-800 line-clamp-2 h-10">
                                        {{ $item->name }}</div>
                                    <div class="text-red-600 font-bold mt-1 text-base">
                                        {{ number_format($item->price_sale, 0, ',', '.') }}₫
                                    </div>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @else
                <div class="mt-10">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">📦 Sản phẩm liên quan</h2>
                    <p class="text-gray-500 italic">Không có sản phẩm liên quan.</p>
                </div>
            @endif
        </div>
        {{-- @endsection --}}
    </div>
</x-layout-site>
