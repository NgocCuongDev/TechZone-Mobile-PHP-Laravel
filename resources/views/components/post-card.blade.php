<div class="bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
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
