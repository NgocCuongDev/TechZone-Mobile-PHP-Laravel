<x-layout-site>
    <x-slot:title>
        {{ $post->title }}
    </x-slot:title>

    <!-- Hero section -->
    <section class="relative h-72 md:h-96 bg-cover bg-center mb-12 rounded-b-xl shadow-md overflow-hidden"
        style="background-image: url('{{ asset('images/posts/' . $post->thumbnail) }}')">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center">
            <h1 class="text-3xl md:text-5xl font-bold text-white text-center drop-shadow-lg animate-fadeIn px-6">
                {{ $post->title }}
            </h1>
        </div>
    </section>

    <!-- Nội dung bài viết -->
    <section>
        <div class="max-w-3xl mx-auto px-4 pb-16">
            <p class="text-gray-500 text-sm text-center mb-4">
                🕓 Đăng ngày {{ \Carbon\Carbon::parse($post->created_at)->format('d/m/Y') }}
            </p>

            <!-- Ảnh chính -->
            <img src="{{ asset('images/posts/' . $post->thumbnail) }}" alt="{{ $post->title }}"
                class="mx-auto rounded-xl shadow-md mb-8 w-100 max-h-[450px] object-cover transition hover:scale-105 duration-300">

            <!-- Mô tả ngắn -->
            <p class="text-gray-600 text-lg leading-relaxed mb-6 text-center italic">
                {{ $post->description }}
            </p>

            <!-- Nội dung bài viết -->
            <div class="prose prose-lg prose-slate max-w-none leading-loose mb-12">
                {!! $post->content !!}
            </div>

            <!-- Chia sẻ -->
            <div class="text-center mt-8">
                <p class="text-gray-600 font-medium mb-2">📢 Chia sẻ bài viết:</p>
                <div class="flex justify-center gap-4">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(Request::url()) }}"
                        target="_blank"
                        class="bg-blue-600 text-white px-4 py-2 rounded-full shadow hover:bg-blue-700 text-sm transition">
                        Facebook
                    </a>
                    <a href="https://zalo.me/share?url={{ urlencode(Request::url()) }}" target="_blank"
                        class="bg-green-500 text-white px-4 py-2 rounded-full shadow hover:bg-green-600 text-sm transition">
                        Zalo
                    </a>
                </div>
            </div>

            <!-- Quay lại -->
            <div class="mt-12 text-center">
                <a href="{{ route('posts.index') }}"
                    class="inline-block bg-gray-800 text-white px-6 py-2 rounded-full shadow hover:bg-gray-900 transition duration-300">
                    ← Quay lại danh sách bài viết
                </a>
            </div>

            <!-- Bài viết liên quan -->
            @if ($relatedPosts->count())
                <section class="mt-20 pt-12 border-t border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">📰 Bài viết liên quan</h2>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($relatedPosts as $related)
                            <div
                                class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden group cursor-pointer">
                                <a href="{{ route('posts.show', $related->slug) }}">
                                    <img src="{{ asset('images/posts/' . $related->thumbnail) }}"
                                        alt="{{ $related->title }}"
                                        class="w-full h-41 object-cover group-hover:scale-105 transition duration-300">
                                    <div class="p-4">
                                        <h3 class="text-lg font-semibold text-gray-800 group-hover:text-blue-600">
                                            {{ $related->title }}
                                        </h3>
                                        <p class="text-gray-600 text-sm mt-1 line-clamp-2">
                                            {{ $related->description }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-2">
                                            {{ \Carbon\Carbon::parse($related->created_at)->format('d/m/Y') }}
                                        </p>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Bình luận -->
            <div class="mt-20">
                <h3 class="text-xl font-semibold text-gray-700 mb-4">💬 Bình luận</h3>
                <div class="fb-comments" data-href="{{ Request::url() }}" data-width="100%" data-numposts="5"
                    data-colorscheme="light">
                </div>
            </div>
        </div>
    </section>

    <x-slot:footer>
        <!-- Facebook SDK -->
        <div id="fb-root"></div>
        <script async defer crossorigin="anonymous"
            src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v17.0" nonce="FbCommentNonce">
        </script>
    </x-slot:footer>
</x-layout-site>
    