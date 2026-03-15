<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                Chỉnh sửa danh mục
            </h2>
            <div>
                <a href="{{ route('post.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>

        <section class="bg-gray-50 py-12">
            <div class="max-w-5xl mx-auto bg-white p-10 rounded-2xl shadow-lg">
                <h1 class="text-3xl font-bold mb-8 text-gray-800 text-center">📝 Thêm Bài Viết</h1>

                @if ($errors->any())
                    <div class="mb-6 text-red-600 bg-red-50 p-4 rounded-lg border border-red-200 shadow-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('post.update', ['post' => $post->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Cột 1 -->
                        <div>
                            <label class="block mb-1 font-medium text-gray-700">Tiêu đề</label>
                            <input type="text" name="title"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500"
                                value="{{ old('title', $post->title) }}" required>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium text-gray-700">Slug</label>
                            <input type="text" name="slug"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500"
                                value="{{ old('slug', $post->slug) }}" required>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-1 font-medium text-gray-700">Mô tả</label>
                            <textarea name="description"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500"
                                rows="2">{{ old('description', $post->description) }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-1 font-medium text-gray-700">Nội dung</label>
                            <textarea name="content" rows="6"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500">{{ old('content', $post->content) }}</textarea>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium text-gray-700">Hình đại diện</label>
                            <input type="file" name="thumbnail" accept="image/*"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm file:mr-4 file:py-2 file:px-4 file:border-0 file:rounded-lg file:bg-blue-600 file:text-white hover:file:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium text-gray-700">Chủ đề</label>
                            <select name="topic_id"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500">
                                <option value="">-- Chọn chủ đề --</option>
                                @foreach ($topics as $topic)
                                    <option value="{{ $topic->id }}"
                                        {{ old('topic_id', $post->topic_id) == $topic->id ? 'selected' : '' }}>
                                        {{ $topic->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium text-gray-700">Loại</label>
                            <select name="type"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500">
                                <option value="post" {{ old('type', $post->type) == 'post' ? 'selected' : '' }}>Post</option>
                                <option value="page" {{ old('type', $post->type) == 'page' ? 'selected' : '' }}>Page</option>
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 font-medium text-gray-700">Trạng thái</label>
                            <select name="status"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-500">
                                <option value="1" {{ old('status', $post->status) == '1' ? 'selected' : '' }}>Hiển thị</option>
                                <option value="0" {{ old('status', $post->status) == '0' ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>
                    </div>

                    <!-- Nút Lưu căn giữa -->
                    <div class="mt-10 text-center">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-xl shadow-md transition-all duration-300">
                            💾 Cập Nhật Bài Viết
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </section>
</x-layout-admin>
