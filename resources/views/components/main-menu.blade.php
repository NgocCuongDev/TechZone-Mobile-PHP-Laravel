<ul class="flex flex-wrap justify-center gap-8 font-semibold text-white py-1">
    @foreach ($mainmenu as $menu)
        <x-main-menu-item :menuitem="$menu" />
    @endforeach
</ul>
