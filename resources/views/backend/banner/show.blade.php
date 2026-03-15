<x-layout-admin>
    <x-slot:title>Chi tiết Banner</x-slot:title>

    <div class="max-w-5xl mx-auto bg-white shadow-xl rounded-2xl p-8 mt-10 border border-gray-200">
        <h2 class="text-3xl font-extrabold text-gray-800 mb-6 border-b pb-4">
            🎯 Thông tin chi tiết Banner
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-base leading-relaxed text-gray-700">
            <div>
                <p class="font-semibold text-gray-600 mb-1">📛 Tên:</p>
                <p class="text-gray-900">{{ $banner->name }}</p>
            </div>
            <div>
                <p class="font-semibold text-gray-600 mb-1">🔗 Liên kết:</p>
                <a href="{{ $banner->link }}" target="_blank" class="text-blue-600 underline hover:text-blue-800 transition">
                    {{ $banner->link }}
                </a>
            </div>
            <div>
                <p class="font-semibold text-gray-600 mb-1">📌 Vị trí hiển thị:</p>
                <p>{{ $banner->position }}</p>
            </div>
            <div>
                <p class="font-semibold text-gray-600 mb-1">📋 Mô tả:</p>
                <p>{{ $banner->description }}</p>
            </div>
            <div>
                <p class="font-semibold text-gray-600 mb-1">🔢 Thứ tự sắp xếp:</p>
                <p>{{ $banner->sort_order }}</p>
            </div>
            <div>
                <p class="font-semibold text-gray-600 mb-1">👁️ Trạng thái:</p>
                <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold 
                    {{ $banner->status == 1 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $banner->status == 1 ? 'Hiển thị' : 'Ẩn' }}
                </span>
            </div>
        </div>

        <div class="mt-10">
            <p class="font-semibold text-gray-600 mb-3 text-lg">🖼️ Ảnh Banner:</p>
            <div class="overflow-hidden rounded-xl border border-gray-300 shadow-md">
                <img src="{{ asset('images/banners/' . $banner->image) }}" alt="{{ $banner->name }}"
                     class="w-full h-auto object-cover transition-transform duration-500 hover:scale-105">
            </div>
        </div>

        <div class="mt-10 flex justify-end space-x-4">
            <a href="{{ route('banner.index') }}"
               class="inline-flex items-center px-5 py-2.5 bg-gray-100 text-gray-800 font-medium rounded-lg border border-gray-300 hover:bg-gray-200 transition">
                ← Quay lại
            </a>
            <a href="{{ route('banner.edit', $banner->id) }}"
               class="inline-flex items-center px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 shadow transition">
                ✏️ Chỉnh sửa
            </a>
        </div>
    </div>
</x-layout-admin>
