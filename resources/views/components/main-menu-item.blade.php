<li class="relative group">
    <a href="{{ url($menu->link) }}" class="block px-4 py-2 hover:text-red-500 transition">
        {{ $menu->name }}
    </a>

    @if (count($mainmenu) > 0)
        <ul class="absolute left-0 top-full mt-2 block bg-black text-white rounded-md shadow-lg z-50 w-48">

            @foreach ($mainmenu as $item)
                <li>
                    <a href="{{ url($item->link) }}" class="block px-4 py-2 hover:bg-gray-200 hover:text-red-500 transition">
                        {{ $item->name }} 
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</li>
