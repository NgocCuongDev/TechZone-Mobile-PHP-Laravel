<x-layout-admin>
    <x-slot:title>Chi tiết Brand</x-slot:title>

    <div
        class="max-w-5xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden p-8 mt-10 space-y-8 border border-gray-200">

        {{-- Header: Avatar + Tên thương hiệu --}}
        <div class="flex items-center space-x-8">
            <img src="{{ asset('images/brands/' . $brand->image) }}" alt="{{ $brand->name }}"
                class="w-36 h-36 object-cover rounded-xl border shadow-md ring-2 ring-gray-300">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">{{ $brand->name }}</h1>
                <p class="text-sm text-gray-500 mt-1">Slug: <span
                        class="font-medium text-gray-700">{{ $brand->slug }}</span></p>
                <p class="mt-3 text-gray-700 leading-relaxed">{{ $brand->description }}</p>
            </div>
        </div>

        {{-- Thông tin chi tiết --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm text-gray-800">
            <div>
                <div class="text-gray-500 font-medium">Thứ tự</div>
                <div class="text-lg font-semibold">{{ $brand->sort_order }}</div>
            </div>
            <div>
                <div class="text-gray-500 font-medium">Trạng thái</div>
                <div>
                    <span
                        class="inline-block px-3 py-1 rounded-full text-white text-xs font-semibold
                    {{ $brand->status == 1 ? 'bg-emerald-600' : 'bg-rose-500' }}">
                        {{ $brand->status == 1 ? 'Hiển thị' : 'Ẩn' }}
                    </span>
                </div>
            </div>
            <div>
                <div class="text-gray-500 font-medium">Ngày tạo</div>
                <div class="text-sm">{{ $brand->created_at->format('d/m/Y H:i') }}</div>
            </div>
            <div>
                <div class="text-gray-500 font-medium">Cập nhật</div>
                <div class="text-sm">{{ $brand->updated_at->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        {{-- Nút quay lại --}}
        <div class="flex justify-end pt-6 border-t">
            <a href="{{ route('brand.index') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                </svg>
                Quay lại danh sách
            </a>
        </div>
    </div>

</x-layout-admin>
