<!-- resources/views/frontend/posts/index.blade.php -->
<x-layout-site>
    <x-slot:title>
        Tất cả bài viết
    </x-slot:title>

    <!-- Hero banner -->
    <section class="bg-gradient-to-r from-blue-50 via-white to-indigo-50 py-16 mb-12 shadow-inner">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-800 mb-4 animate-fadeIn">
                Tất cả bài viết
            </h1>
            <p class="text-gray-500 text-lg">Khám phá những thông tin, chia sẻ và tin tức mới nhất từ chúng tôi.</p>
        </div>
    </section>

    <!-- Danh sách bài viết -->
    <section>
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($posts as $post)
                    <div
                        class="bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
                        <div class="relative aspect-[3/2] bg-white overflow-hidden">
                            <img src="{{ asset('images/posts/' . $post->thumbnail) }}" alt="{{ $post->title }}"
                                class="w-full h-full object-contain">
                        </div>

                        <div class="p-6 flex flex-col justify-between h-60">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900 hover:text-blue-600 transition">
                                    <a href="{{ route('posts.show', $post->slug) }}">
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                <p class="text-gray-600 text-sm mt-3 line-clamp-3">
                                    {{ $post->description }}
                                </p>
                            </div>

                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-xs text-gray-400">
                                    {{ \Carbon\Carbon::parse($post->created_at)->format('d/m/Y') }}
                                </span>

                                <a href="{{ route('posts.show', $post->slug) }}"
                                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-full transition-all">
                                    ➤ Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10 flex justify-center">
                {{ $posts->links() }}
            </div>
        </div>
    </section>

    <x-slot:footer></x-slot:footer>
</x-layout-site>
