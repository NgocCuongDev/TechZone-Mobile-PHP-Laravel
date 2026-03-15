<x-layout-admin>
    <x-slot:title>Chi tiết sản phẩm</x-slot:title>

    <div class="container mx-auto px-4 md:px-8 py-10">
        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-200">
            <!-- Header -->
            <div class="bg-gradient-to-r from-indigo-600 to-blue-500 text-white px-6 py-4">
                <h1 class="text-2xl md:text-3xl font-bold">🛍️ Chi tiết sản phẩm</h1>
                <p class="text-sm opacity-80">Xem đầy đủ thông tin sản phẩm hiện tại</p>
            </div>

            <!-- Body -->
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8 text-gray-800 text-base">
                <div class="space-y-4">
                    <p><span class="font-semibold">📛 Tên sản phẩm:</span> {{ $product->name }}</p>
                    <p><span class="font-semibold">🔗 Slug:</span> {{ $product->slug }}</p>
                    <p><span class="font-semibold">📂 Danh mục:</span> {{ $product->category->name ?? 'Không xác định' }}</p>
                    <p><span class="font-semibold">🏷️ Thương hiệu:</span> {{ $product->brand->name ?? 'Không xác định' }}</p>
                    <p><span class="font-semibold">📦 Số lượng:</span> {{ $product->qty }}</p>
                    <p>
                        <span class="font-semibold">🚦 Trạng thái:</span>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-white text-sm font-medium
                            {{ $product->status == 1 ? 'bg-green-600' : 'bg-red-600' }}">
                            {{ $product->status == 1 ? 'Hiển thị' : 'Ẩn' }}
                        </span>
                    </p>
                </div>

                <div class="space-y-4">
                    <p><span class="font-semibold">💰 Giá gốc:</span> {{ number_format($product->price_buy) }}₫</p>
                    <p><span class="font-semibold">🔥 Giá khuyến mãi:</span> {{ number_format($product->price_sale) }}₫</p>
                    <div>
                        <p class="font-semibold">📝 Mô tả:</p>
                        <p class="text-gray-700 text-sm italic">{{ $product->description }}</p>
                    </div>
                    <div>
                        <p class="font-semibold">🖼️ Thumbnail:</p>
                        @if ($product->thumbnail)
                            <img src="{{ asset('images/products/' . $product->thumbnail) }}"
                                 alt="{{ $product->name }}"
                                 class="w-48 mt-2 rounded-lg shadow-lg border border-gray-300">
                        @else
                            <p class="text-sm text-red-500 italic">Không có ảnh</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Nội dung -->
            <div class="px-6 pb-6 mt-4">
                <h2 class="text-xl font-semibold text-gray-800 mb-2">📚 Nội dung chi tiết:</h2>
                <div class="prose max-w-none border p-5 bg-gray-50 rounded-xl shadow-inner">
                    {!! $product->content !!}
                </div>
            </div>

            <!-- Back button -->
            <div class="px-6 pb-6">
                <a href="{{ route('product.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-md transition">
                    ← Quay lại danh sách
                </a>
            </div>
        </div>
    </div>
</x-layout-admin>
