<x-layout-site>
    <x-slot:title>Kết quả tìm kiếm</x-slot:title>

    <section class="bg-gray-50 py-6">
        <div class="container mx-auto px-3 md:px-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4 border-b pb-2">
                Kết quả tìm kiếm cho: "{{ $query }}"
            </h1>

            @if ($products->count())
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <div class="bg-white rounded-xl shadow-md p-4 hover:shadow-xl transition duration-300">
                            <img src="{{ asset('images/products/' . $product->thumbnail) }}" alt="{{ $product->name }}"
                                class="w-full h-70 object-cover rounded-lg mb-4">

                            <h2 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2">
                                {{ $product->name }}
                            </h2>

                            <div class="text-blue-600 font-bold text-base">
                                {{ number_format($product->price_sale) }}₫
                            </div>

                            <a href="{{ route('site.product_detail', $product->slug) }}"
                                class="mt-3 inline-block text-sm text-white bg-blue-600 hover:bg-blue-700 px-4 py-1 rounded-full transition">
                                Xem chi tiết
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <p class="text-gray-600">Không tìm thấy sản phẩm nào khớp với từ khóa.</p>
            @endif
        </div>
    </section>
</x-layout-site>
