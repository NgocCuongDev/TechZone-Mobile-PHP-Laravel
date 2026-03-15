<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                Chỉnh sửa danh mục
            </h2>
            <div>
                <a href="{{ route('banner.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>

        <section class="py-16 px-4 bg-gray-100 min-h-screen">
            <div class="max-w-4xl mx-auto bg-white/90 backdrop-blur-md p-10 rounded-3xl shadow-xl">
                <h2 class="text-3xl font-bold text-center text-gray-800 mb-8 flex items-center justify-center gap-2">
                    🖼️ <span>Cập nhật Banner</span>
                </h2>

                {{-- Hiển thị lỗi --}}
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg shadow-sm">
                        <strong class="block text-lg font-semibold mb-2">⚠️ Đã xảy ra lỗi:</strong>
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('banner.update', ['banner' => $banner->id]) }}" method="POST"
                    enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @csrf
                    @method('PUT')

                    {{-- Tên banner --}}
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Tên banner <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $banner->name) }}"
                            placeholder="Nhập tên banner"
                            class="w-full px-5 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition"
                            required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Link --}}
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Link (URL)</label>
                        <input type="url" name="link" value="{{ old('link', $banner->link) }}"
                            placeholder="https://example.com"
                            class="w-full px-5 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                        @error('link')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Hình ảnh mới --}}
                    <div>
                        <label for="image" class="block text-gray-700 font-semibold mb-2">Hình ảnh mới</label>
                        <input type="file" name="image" id="imageInput" accept="image/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-white shadow-sm focus:outline-none transition">
                        @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Xem trước hình ảnh hiện tại --}}
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Hình ảnh hiện tại</label>
                        @if ($banner->image)
                            <div class="border border-dashed border-gray-300 rounded-xl overflow-hidden">
                                <img src="{{ asset('storage/' . $banner->image) }}" alt="Banner hiện tại"
                                    class="w-full h-40 object-contain bg-gray-50">
                            </div>
                        @else
                            <p class="text-sm text-gray-500 italic">Không có hình ảnh</p>
                        @endif
                    </div>

                    {{-- Vị trí hiển thị --}}
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Vị trí hiển thị</label>
                        <select name="position"
                            class="w-full px-5 py-3 border border-gray-300 rounded-xl bg-white shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="slideshow"
                                {{ old('position', $banner->position) == 'slideshow' ? 'selected' : '' }}>Slideshow
                            </option>
                            <option value="ads" {{ old('position', $banner->position) == 'ads' ? 'selected' : '' }}>
                                Ads</option>
                        </select>
                        @error('position')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Mô tả --}}
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-semibold mb-2">Mô tả</label>
                        <textarea name="description" rows="4" placeholder="Nhập mô tả..."
                            class="w-full px-5 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition">{{ old('description', $banner->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Thứ tự hiển thị --}}
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Thứ tự hiển thị</label>
                        <input type="number" name="sort_order"
                            value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
                            class="w-full px-5 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                        @error('sort_order')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Trạng thái --}}
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Trạng thái</label>
                        <select name="status"
                            class="w-full px-5 py-3 border border-gray-300 rounded-xl bg-white shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="1" {{ old('status', $banner->status) == '1' ? 'selected' : '' }}>Hiển
                                thị</option>
                            <option value="0" {{ old('status', $banner->status) == '0' ? 'selected' : '' }}>Ẩn
                            </option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Nút Lưu -->
                    <div class="md:col-span-2 flex justify-center pt-6">
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-blue-600 text-white text-lg font-semibold px-6 py-3 rounded-full shadow-lg hover:bg-blue-700 transition duration-300">
                            <span role="img" aria-label="floppy">💾</span>
                            <span>Cập Nhật Banner</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

    </section>
</x-layout-admin>
