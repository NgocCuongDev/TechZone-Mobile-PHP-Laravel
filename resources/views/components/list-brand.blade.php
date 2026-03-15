<div class="space-y-4 mt-6">
    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
        <i class="fa fa-tags text-green-500"></i> Thương hiệu
    </h2>
    <ul class="listbrand space-y-3 max-h-[300px] overflow-y-auto pr-2">
        @foreach ($listbrand as $brand)
        <li>
            <label
                for="brand{{ $brand->id }}"
                class="flex items-center gap-3 p-2 rounded-xl cursor-pointer hover:bg-gray-100 transition"
            >
                <input
                    type="checkbox"
                    id="brand{{ $brand->id }}"
                    value="{{ $brand->id }}"
                    onchange="LocDuLieu()"
                    class="accent-green-600 w-4 h-4 mt-0.5"
                >
                <span class="text-gray-800 text-sm">{{ $brand->name }}</span>
            </label>
        </li>
        @endforeach
    </ul>
</div>
