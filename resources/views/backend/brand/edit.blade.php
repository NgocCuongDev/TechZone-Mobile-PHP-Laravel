<x-layout-admin>
    <section>
        {{-- Tiêu đề --}}
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                Chỉnh sửa danh mục
            </h2>
            <div>
                <a href="{{ route('brand.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>


        {{-- Nội dung chính --}}
        <div class="bg-gray-100 py-12 min-h-screen">
            <div class="max-w-7xl mx-auto bg-white p-12 rounded-3xl shadow-xl">
                {{-- Thông báo --}}
                @if (session('success'))
                    <div class="mb-8 bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl text-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-8 bg-red-100 text-red-700 p-6 rounded-xl text-lg">
                        <strong class="block mb-2 font-semibold">Lỗi:</strong>
                        <ul class="list-disc pl-6 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form --}}
                <form action="{{ route('brand.update', ['brand' => $brand->id]) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 text-lg">
                        {{-- Cột trái --}}
                        <div class="space-y-6">
                            {{-- Tên Brand --}}
                            <div>
                                <label class="block font-semibold text-gray-700 mb-2">Tên Brand <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $brand->name) }}"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-3 text-lg focus:ring-2 focus:ring-blue-500 @error('name') @enderror">
                                @error('name')
                                    <p class="text-red-500 mt-2 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Slug --}}
                            <div>
                                <label class="block font-semibold text-gray-700 mb-2">Slug</label>
                                <input type="text" name="slug" value="{{ old('slug', $brand->slug) }}"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-3 text-lg focus:ring-2 focus:ring-blue-500 @error('slug') @enderror">
                                @error('slug')
                                    <p class="text-red-500 mt-2 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Hình ảnh --}}
                            <div>
                                <label class="block font-semibold text-gray-700 mb-2">Hình ảnh</label>
                                <input type="file" name="image"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-3 bg-gray-50 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200">
                                @error('image')
                                    <p class="text-red-500 mt-2 text-sm">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Cột phải --}}
                        <div class="space-y-6">
                            {{-- Mô tả --}}
                            <div>
                                <label class="block font-semibold text-gray-700 mb-2">Mô tả</label>
                                <textarea name="description" rows="5"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-3 text-lg focus:ring-2 focus:ring-blue-500 @error('description') @enderror">{{ old('description', $brand->description) }}</textarea>
                                @error('description')
                                    <p class="text-red-500 mt-2 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Thứ tự --}}
                            <div>
                                <label class="block font-semibold text-gray-700 mb-2">Thứ tự hiển thị</label>
                                <input type="number" name="sort_order"
                                    value="{{ old('sort_order', $brand->sort_order) }}"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-3 text-lg focus:ring-2 focus:ring-blue-500 @error('sort_order') @enderror">
                                @error('sort_order')
                                    <p class="text-red-500 mt-2 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Trạng thái --}}
                            <div>
                                <label class="block font-semibold text-gray-700 mb-2">Trạng thái</label>
                                <select name="status"
                                    class="w-full border border-gray-300 rounded-2xl px-5 py-3 text-lg focus:ring-2 focus:ring-blue-500 @error('status') @enderror">
                                    <option value="1"
                                        {{ old('status', $brand->status) == '1' ? 'selected' : '' }}>Hiển thị</option>
                                    <option value="0"
                                        {{ old('status', $brand->status) == '0' ? 'selected' : '' }}>Ẩn</option>
                                </select>
                                @error('status')
                                    <p class="text-red-500 mt-2 text-sm">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>
                    {{-- Nút submit ở giữa --}}
                    <div class="pt-8 flex justify-center">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-lg px-8 py-3 rounded-2xl transition duration-200 shadow-lg">
                            💾 Cập Nhật Brand
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layout-admin>
