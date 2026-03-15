<x-layout-admin>
    <x-slot:title>Chi tiết bài viết</x-slot:title>

    <div class="container mx-auto px-4 md:px-8 py-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 md:p-10 border border-gray-200">
            <h1 class="text-3xl font-bold text-blue-700 flex items-center gap-2 mb-8">
                📝 Chi tiết bài viết
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-800">
                <div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Tiêu đề</p>
                        <h2 class="text-lg font-semibold">{{ $post->title }}</h2>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Slug</p>
                        <p class="text-base">{{ $post->slug }}</p>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Loại bài viết</p>
                        <p class="text-base font-medium">{{ $post->type }}</p>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Chủ đề</p>
                        <p class="text-base">{{ $post->topic_id }}</p>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Trạng thái</p>
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                            {{ $post->status == 1 ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                            {{ $post->status == 1 ? 'Hiển thị' : 'Ẩn' }}
                        </span>
                    </div>
                </div>

                <div>
                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Mô tả ngắn</p>
                        <p>{{ $post->description }}</p>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-500">Ảnh Thumbnail</p>
                        @if ($post->thumbnail)
                            <img src="{{ asset('images/posts/' . $post->thumbnail) }}" alt="Thumbnail"
                                class="rounded-lg shadow-md mt-2 w-full max-w-xs">
                        @else
                            <p>Không có ảnh</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-10">
                <p class="text-sm text-gray-500 mb-1">Nội dung chi tiết</p>
                <div class="prose max-w-none border rounded-lg p-5 bg-gray-50">
                    {!! $post->content !!}
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('post.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                    ← Quay lại danh sách
                </a>

                <a href="{{ route('post.edit', $post->id) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-yellow-500 text-white hover:bg-yellow-600 transition">
                    ✏️ Chỉnh sửa
                </a>
            </div>
        </div>
    </div>
</x-layout-admin>
