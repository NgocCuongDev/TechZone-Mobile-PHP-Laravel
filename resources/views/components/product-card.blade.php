@props(['productrow', 'type' => ''])
<div class="relative bg-white rounded-xl shadow-md p-4 w-full max-w-full hover:shadow-xl transition duration-300">

    {{-- Giảm giá --}}
    @if ($productrow->price_buy > $productrow->price_sale)
        <div class="absolute top-0 left-0 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-br-md">
            Giảm
            {{ round((($productrow->price_buy - $productrow->price_sale) / $productrow->price_buy) * 100) }}%
        </div>
    @endif

    {{-- Trả góp --}}
    <div
        class="absolute top-0 right-0 bg-blue-100 text-blue-700 text-xs font-medium px-2 py-1 rounded-bl-md border border-blue-300">
        Trả góp 0%
    </div>

    {{-- Ảnh sản phẩm --}}
    <a href="{{ $productrow->detailUrl ?? '#' }}">
        <img src="{{ asset('images/products/' . $productrow->thumbnail) }}" alt="{{ $productrow->name }}"
            class="h-60 w-full object-contain my-2" />
    </a>

    {{-- Tên sản phẩm --}}
    <h2 class="text-gray-800 font-semibold text-sm leading-tight line-clamp-2">{{ $productrow->name }}</h2>

    {{-- Thông số ngắn --}}
    <div class="flex flex-wrap gap-1 my-1 text-xs">
        <span class="bg-gray-200 text-gray-700 rounded-full px-2">6.1 inches</span>
        <span class="bg-gray-200 text-gray-700 rounded-full px-2">6 GB</span>
        <span class="bg-gray-200 text-gray-700 rounded-full px-2">128 GB</span>
    </div>

    {{-- Giá --}}
    <div>
        @if ($showPriceSale ?? true)
            <div class="text-red-600 font-bold text-base">
                {{ number_format($productrow->price_sale, 0, ',', '.') }}đ
            </div>
            <div class="line-through text-gray-500 text-xs">
                {{ number_format($productrow->price_buy, 0, ',', '.') }}đ
            </div>
        @else
            <div class="text-red-600 font-bold text-base">
                {{ number_format($productrow->price_buy, 0, ',', '.') }}đ
            </div>
        @endif
    </div>

    <div class="text-red-500 text-xs mt-1">
        Smember giảm thêm {{ number_format(127000, 0, ',', '.') }}đ
    </div>

    {{-- Mô tả ngắn --}}
    <div class="bg-gray-100 text-gray-700 text-xs rounded-md p-1 mt-1 line-clamp-2">
        {{ $productrow->content }}
    </div>

    {{-- Sao & yêu thích --}}
    <div class="flex items-center justify-between mt-2">
        <div class="flex space-x-0.5">
            @for ($i = 0; $i < 5; $i++)
                <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.975a1 1 0 00.95.69h4.178c.969 0 1.371 1.24.588 1.81l-3.388 2.46a1 1 0 00-.364 1.118l1.286 3.975c.3.921-.755 1.688-1.538 1.118l-3.388-2.46a1 1 0 00-1.175 0l-3.388 2.46c-.783.57-1.838-.197-1.538-1.118l1.286-3.975a1 1 0 00-.364-1.118L2.45 9.402c-.783-.57-.38-1.81.588-1.81h4.178a1 1 0 00.95-.69l1.286-3.975z" />
                </svg>
            @endfor
        </div>
        <button class="flex items-center text-gray-500 hover:text-red-500 text-xs">
            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path
                    d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" />
            </svg>
            Yêu thích
        </button>
    </div>

    {{-- Tăng giảm số lượng + nút --}}
    <form method="POST" action="{{ route('frontend.cart.add', $productrow->id) }}" class="mt-3 space-y-2">
        @csrf
        <div class="flex items-center justify-center gap-2">
            <button type="button" onclick="decreaseCardQty({{ $productrow->id }}, '{{ $type }}')"
                class="w-7 h-7 rounded-full bg-gray-200 hover:bg-gray-300 text-sm font-bold">−</button>

            <input id="{{ $type }}cardQty{{ $productrow->id }}" type="number" name="quantity" value="1"
                min="1" class="w-14 h-8 text-center border rounded text-sm text-gray-800 px-2 py-1" />

            <button type="button" onclick="increaseCardQty({{ $productrow->id }}, '{{ $type }}')"
                class="w-7 h-7 rounded-full bg-gray-200 hover:bg-gray-300 text-sm font-bold">+</button>
        </div>

        <div class="grid grid-cols-2 gap-2">
            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold py-2 rounded-xl shadow transition">
                🛒 Giỏ hàng
            </button>
            <button type="submit" formaction="{{ route('frontend.cart.buynow', $productrow->id) }}"
                onclick="setBuyNowQty({{ $productrow->id }}, '{{ $type }}')"
                class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2 rounded-xl shadow transition">
                ⚡ Mua ngay
            </button>
        </div>
    </form>

    @if ($productrow->qty == 0)
        <div class="absolute inset-0 bg-white bg-opacity-70 flex items-center justify-center rounded-xl">
            <span class="text-red-600 font-bold text-sm">HẾT HÀNG</span>
        </div>
    @endif
</div>
