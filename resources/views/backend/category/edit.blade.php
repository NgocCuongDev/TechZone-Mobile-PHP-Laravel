<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                Chỉnh sửa danh mục
            </h2>
            <div>
                <a href="{{ route('category.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>


        <section class="bg-gradient-to-br from-gray-50 to-white py-16 px-4">
            <div class="max-w-7xl mx-auto bg-white border border-gray-200 rounded-3xl shadow-2xl p-12">
                {{-- Hiển thị lỗi --}}
                @if ($errors->any())
                    <div class="mb-8 bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-xl">
                        <strong class="font-bold block mb-2">Đã xảy ra lỗi:</strong>
                        <ul class="list-disc space-y-1 pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('category.update', ['category' => $category->id]) }}" method="POST"
                    enctype="multipart/form-data" class="animate-fade-in">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">
                        <!-- Cột trái (3/4) -->
                        <div class="lg:col-span-3 space-y-8">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-500 mb-2">Tên danh
                                    mục</label>
                                <input type="text" id="name" name="name"
                                    value="{{ old('name', $category->name) }}"
                                    class="w-full bg-gray-50 border border-gray-300 rounded-xl px-5 py-4 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="Tên danh mục" required>
                                @error('name')
                                    <div class="text-sm text-red-500 mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label for="slug" class="block text-sm font-medium text-gray-500 mb-2">Slug (tùy
                                    chọn)</label>
                                <input type="text" id="slug" name="slug"
                                    value="{{ old('slug', $category->slug) }}"
                                    class="w-full bg-gray-50 border border-gray-300 rounded-xl px-5 py-4 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="slug-tu-dong-hoac-tu-dien">
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-500 mb-2">Mô
                                    tả</label>
                                <textarea id="description" name="description" rows="5"
                                    class="w-full bg-gray-50 border border-gray-300 rounded-xl px-5 py-4 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="Mô tả chi tiết">{{ old('description', $category->description) }}</textarea>
                            </div>
                        </div>

                        <!-- Cột phải (1/4) -->
                        <div class="space-y-8">
                            <div>
                                <label for="parent_id" class="block text-sm font-medium text-gray-500 mb-2">Danh mục
                                    cha</label>
                                <select name="parent_id" id="parent_id"
                                    class="w-full bg-white border border-gray-300 rounded-xl px-5 py-4 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">-- Không chọn --</option>
                                    @foreach ($list as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ old('parent_id', $category->parent_id) == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="sort_order" class="block text-sm font-medium text-gray-500 mb-2">Thứ
                                    tự</label>
                                <input type="number" id="sort_order" name="sort_order"
                                    value="{{ old('sort_order', $category->sort_order) }}"
                                    class="w-full bg-white border border-gray-300 rounded-xl px-5 py-4 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="image" class="block text-sm font-medium text-gray-500 mb-2">Hình
                                    ảnh</label>
                                <input type="file" id="image" name="image"
                                    class="w-full bg-white border border-gray-300 rounded-xl px-5 py-4 text-gray-800 file:mr-4 file:py-2 file:px-4 file:border-0 file:rounded-full file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                @error('image')
                                    <div class="text-sm text-red-500 mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-500 mb-2">Trạng
                                    thái</label>
                                <select name="status" id="status"
                                    class="w-full bg-white border border-gray-300 rounded-xl px-5 py-4 text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="1"
                                        {{ old('status', $category->status) == '1' ? 'selected' : '' }}>Hiển thị
                                    </option>
                                    <option value="0"
                                        {{ old('status', $category->status) == '0' ? 'selected' : '' }}>Ẩn</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Nút Lưu -->
                    <div class="md:col-span-2 flex justify-center pt-6">
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-blue-600 text-white text-lg font-semibold px-6 py-3 rounded-full shadow-lg hover:bg-blue-700 transition duration-300">
                            <span role="img" aria-label="floppy">💾</span>
                            <span>Cập Nhật Danh Mục</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </section>
</x-layout-admin>
