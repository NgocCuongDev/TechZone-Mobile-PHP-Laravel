<h2 class="text-3xl font-extrabold text-white mb-4 relative inline-block">
    BÀI VIẾT MỚI
    <span class="block h-1 bg-red-500 mt-1 w-55"></span>
</h2>

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }

    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<div
    id="scrollContainerPost"
    class="overflow-x-auto scrollbar-hide cursor-grab active:cursor-grabbing select-none touch-pan-x"
    style="-webkit-overflow-scrolling: touch;">
    <div class="flex space-x-4 min-w-max px-1 pb-2">
        @foreach ($post_list as $post)
            <div class="w-[300px] shrink-0">
                <x-post-card :postrow="$post" />
            </div>
        @endforeach
    </div>
</div>
