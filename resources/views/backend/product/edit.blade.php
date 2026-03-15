<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                Chỉnh sửa danh mục
            </h2>
            <div>
                <a href="{{ route('product.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>

        <section class="py-10">
            <div class="max-w-5xl mx-auto bg-white shadow-2xl rounded-2xl p-10 border border-gray-200">
                <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">🛒 Thêm sản phẩm</h2>

                @if ($errors->any())
                    <div class="mb-8 p-4 bg-red-100 text-red-700 rounded-lg border border-red-300">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('product.update', ['product' => $product->id]) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Category --}}
                        <div>
                            <label for="category_id" class="block font-semibold mb-1">Danh mục</label>
                            <select name="category_id" id="category_id"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition">
                                <option value="">-- Chọn danh mục --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Brand --}}
                        <div>
                            <label for="brand_id" class="block font-semibold mb-1">Thương hiệu</label>
                            <select name="brand_id" id="brand_id"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition">
                                <option value="">-- Chọn thương hiệu --</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Name --}}
                        <div>
                            <label for="name" class="block font-semibold mb-1">Tên sản phẩm</label>
                            <input type="text" name="name" id="name"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition"
                                value="{{ old('name', $product->name) }}">
                        </div>

                        {{-- Slug --}}
                        <div>
                            <label for="slug" class="block font-semibold mb-1">Slug</label>
                            <input type="text" name="slug" id="slug"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition"
                                value="{{ old('slug') }}">
                        </div>

                        {{-- Description --}}
                        <div class="md:col-span-2">
                            <label for="description" class="block font-semibold mb-1">Mô tả ngắn</label>
                            <textarea name="description" id="description" rows="2"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition">{{ old('description', $product->description) }}</textarea>
                        </div>

                        {{-- Content --}}
                        <div class="md:col-span-2">
                            <label for="content" class="block font-semibold mb-1">Nội dung chi tiết</label>
                            <textarea name="content" id="content" rows="5"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition">{{ old('content', $product->content) }}</textarea>
                        </div>

                        {{-- Price Buy --}}
                        <div>
                            <label for="price_buy" class="block font-semibold mb-1">Giá nhập</label>
                            <input type="number" step="0.01" name="price_buy" id="price_buy"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition"
                                value="{{ old('price_buy', $product->price_buy) }}">
                        </div>

                        {{-- Price Sale --}}
                        <div>
                            <label for="price_sale" class="block font-semibold mb-1">Giá bán</label>
                            <input type="number" step="0.01" name="price_sale" id="price_sale"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition"
                                value="{{ old('price_sale', $product->price_sale) }}">
                        </div>

                        {{-- Quantity --}}
                        <div>
                            <label for="qty" class="block font-semibold mb-1">Số lượng</label>
                            <input type="number" name="qty" id="qty"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition"
                                value="{{ old('qty', $product->qty) }}">
                        </div>

                        {{-- Thumbnail --}}
                        <div>
                            <label for="thumbnail" class="block font-semibold mb-1">Ảnh đại diện</label>
                            <input type="file" name="thumbnail" id="thumbnail"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 file:mr-4 file:py-2 file:px-4 file:border-0 file:rounded file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition" />
                        </div>

                        {{-- Status --}}
                        <div>
                            <label for="status" class="block font-semibold mb-1">Trạng thái</label>
                            <select name="status" id="status"
                                class="w-full border-2 border-gray-300 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500 transition">
                                <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>Hiển thị</option>
                                <option value="0" {{ old('status', $product->status) === '0' ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="pt-8 text-center">
                        <button type="submit"
                            class="inline-block px-8 py-3 bg-blue-600 text-white text-lg font-semibold rounded-xl hover:bg-blue-700 shadow-lg transition duration-300">
                            💾 Cập Nhật Sản Phẩm
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </section>
</x-layout-admin>
