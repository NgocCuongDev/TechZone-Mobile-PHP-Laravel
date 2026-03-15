<x-layout-site>
    <x-slot:title>Thanh toán</x-slot:title>

    <div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow">
        <h1 class="text-xl font-bold mb-4 text-gray-800">🧾 Thanh toán</h1>

        @if (session('success'))
            <div class="mb-4 bg-green-100 text-green-700 p-2 rounded">{{ session('success') }}</div>
        @endif

        @if (count($cart) === 0)
            <div class="bg-yellow-100 text-yellow-800 p-4 rounded">
                Giỏ hàng của bạn đang trống.
            </div>
        @else
            {{-- Danh sách sản phẩm --}}
            <div class="mb-6">
                <h2 class="text-lg font-semibold mb-2">🛒 Sản phẩm trong giỏ</h2>
                <ul class="divide-y">
                    @foreach ($cart as $item)
                        <li class="py-3 flex items-center gap-4">
                            <img src="{{ asset('images/products/' . $item['thumbnail']) }}"
                                 alt="{{ $item['name'] }}"
                                 class="w-14 h-14 object-contain border rounded" />

                            <div class="flex-1">
                                <div class="text-sm font-medium text-gray-800">{{ $item['name'] }}</div>
                                <div class="text-xs text-gray-500">Số lượng: {{ $item['quantity'] }}</div>
                            </div>

                            <div class="text-red-600 font-semibold text-sm">
                                {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}đ
                            </div>
                        </li>
                    @endforeach
                </ul>

                <hr class="my-4">

                @php
                    $total = collect($cart)->reduce(fn($sum, $item) => $sum + $item['price'] * $item['quantity'], 0);
                @endphp

                <div class="text-right font-semibold text-lg">
                    Tổng cộng: <span class="text-red-600">{{ number_format($total, 0, ',', '.') }}đ</span>
                </div>
            </div>

            {{-- Form nhập thông tin --}}
            <form action="{{ route('frontend.cart.checkout.process') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block font-medium text-sm mb-1">Họ và tên</label>
                    <input type="text" name="name" required class="w-full border rounded p-2"
                           value="{{ old('name') }}">
                </div>

                <div>
                    <label class="block font-medium text-sm mb-1">Số điện thoại</label>
                    <input type="text" name="phone" required class="w-full border rounded p-2"
                           value="{{ old('phone') }}">
                </div>

                <div>
                    <label class="block font-medium text-sm mb-1">Email</label>
                    <input type="email" name="email" required class="w-full border rounded p-2"
                           value="{{ old('email') }}">
                </div>

                <div>
                    <label class="block font-medium text-sm mb-1">Địa chỉ nhận hàng</label>
                    <textarea name="address" rows="3" required class="w-full border rounded p-2">{{ old('address') }}</textarea>
                </div>

                <div class="text-right">
                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                        ✅ Xác nhận đặt hàng
                    </button>
                </div>
            </form>
        @endif
    </div>
</x-layout-site>
