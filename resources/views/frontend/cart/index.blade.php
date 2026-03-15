<x-layout-site>
    <x-slot:title>Giỏ hàng</x-slot:title>

    <div class="max-w-4xl mx-auto p-4">
        <h1 class="text-xl font-bold text-gray-800 mb-4">🛒 Giỏ hàng của bạn</h1>

        @if (session('success'))
            <div class="mb-4 text-green-600 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if (count($cart) === 0)
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded">
                Giỏ hàng của bạn đang trống.
            </div>
        @else
            <div class="space-y-4">
                @php $total = 0; @endphp
                @foreach ($cart as $id => $item)
                    @php $total += $item['price'] * $item['quantity']; @endphp
                    <div class="flex items-center bg-white shadow rounded-xl p-4">
                        <img src="{{ asset('images/products/' . $item['thumbnail']) }}"
                             alt="{{ $item['name'] }}"
                             class="w-20 h-20 object-contain rounded-md mr-4" />

                        <div class="flex-1">
                            <h2 class="font-semibold text-gray-800">{{ $item['name'] }}</h2>
                            <div class="text-red-600 font-bold text-sm">
                                {{ number_format($item['price'], 0, ',', '.') }}đ
                            </div>

                            {{-- Nút tăng giảm số lượng --}}
                            <form method="POST" action="{{ route('frontend.cart.update', $id) }}" class="flex items-center gap-2 mt-2">
                                @csrf
                                <button type="submit" name="action" value="decrease"
                                        class="w-8 h-8 flex items-center justify-center bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                    -
                                </button>
                                <span class="px-3 text-sm">{{ $item['quantity'] }}</span>
                                <button type="submit" name="action" value="increase"
                                        class="w-8 h-8 flex items-center justify-center bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                                    +
                                </button>
                            </form>
                        </div>

                        {{-- Xoá sản phẩm --}}
                        <form action="{{ route('frontend.cart.remove', $id) }}" method="POST" class="ml-4">
                            @csrf
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">
                                ❌ Xoá
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            {{-- Tổng tiền và nút thanh toán --}}
            <div class="mt-6 text-right">
                <div class="mb-2 text-lg font-semibold text-gray-800">
                    Tổng tiền: <span class="text-red-600">{{ number_format($total, 0, ',', '.') }}đ</span>
                </div>
                <a href="{{ route('frontend.cart.checkout') }}"
                   class="inline-block bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                    Thanh toán
                </a>
            </div>
        @endif
    </div>
</x-layout-site>
