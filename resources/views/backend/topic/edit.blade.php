<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                Chỉnh sửa danh mục
            </h2>
            <div>
                <a href="{{ route('topic.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>

        <section class="max-w-5xl mx-auto mt-12 bg-white p-10 rounded-3xl shadow-2xl">
            <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center tracking-wide">🎯 Thêm Topic Mới</h2>

            <form action="{{ route('topic.update', ['topic' => $topic->id]) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @csrf
                @method('PUT')
                <!-- Tên topic -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">📌 Tên topic</label>
                    <input type="text" name="name" value="{{ old('name', $topic->name) }}"
                        class="w-full rounded-2xl border border-gray-300 p-4 focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm"
                        placeholder="Nhập tên topic..." required>
                </div>

                <!-- Slug -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">🔗 Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $topic->slug) }}"
                        class="w-full rounded-2xl border border-gray-300 p-4 focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm"
                        placeholder="tieu-de-topic" required>
                </div>

                <!-- Thứ tự -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">🔢 Thứ tự</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $topic->sort_order, 0) }}"
                        class="w-full rounded-2xl border border-gray-300 p-4 focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm"
                        min="0">
                </div>

                <!-- Trạng thái -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">👁️ Trạng thái</label>
                    <select name="status"
                        class="w-full rounded-2xl border border-gray-300 p-4 focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm bg-white">
                        <option value="1" {{ old('status', $topic->status) == 1 ? 'selected' : '' }}>✅ Hiện</option>
                        <option value="0" {{ old('status', $topic->status) == 0 ? 'selected' : '' }}>🚫 Ẩn</option>
                    </select>
                </div>

                <!-- Mô tả -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">📝 Mô tả</label>
                    <textarea name="description" rows="4"
                        class="w-full rounded-2xl border border-gray-300 p-4 focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm"
                        placeholder="Mô tả chi tiết về topic...">{{ old('description', $topic->description) }}</textarea>
                </div>

                <!-- Người tạo -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-semibold mb-2">👤 Người tạo</label>
                    <select name="created_by"
                        class="w-full rounded-2xl border border-gray-300 p-4 bg-white focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm">
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ old('created_by', $topic->created_by) == $user->id ? 'selected' : '' }}>
                                {{ $user->username }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Nút Lưu -->
                <div class="md:col-span-2 flex justify-center pt-6">
                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-blue-600 text-white text-lg font-semibold px-6 py-3 rounded-full shadow-lg hover:bg-blue-700 transition duration-300">
                        <span role="img" aria-label="floppy">💾</span>
                        <span>Cập Nhật Topic</span>
                    </button>
                </div>
            </form>
        </section>
    </section>
</x-layout-admin>
