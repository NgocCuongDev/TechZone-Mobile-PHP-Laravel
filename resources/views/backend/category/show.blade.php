<x-layout-admin>
    <x-slot:title>Chi tiết danh mục</x-slot:title>

    <div class="max-w-5xl mx-auto mt-10 bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="p-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-3xl font-bold text-gray-800">📁 {{ $category->name }}</h1>
                <a href="{{ route('category.index') }}"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gray-700 rounded hover:bg-gray-800">
                    ← Quay lại danh sách
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-4 text-gray-700 text-sm">
                    <div><span class="font-semibold">ID:</span> {{ $category->id }}</div>
                    <div><span class="font-semibold">Slug:</span> {{ $category->slug }}</div>
                    <div><span class="font-semibold">Thứ tự hiển thị:</span> {{ $category->sort_order }}</div>
                    <div><span class="font-semibold">Danh mục cha:</span> {{ $category->parent_id }}</div>
                    <div>
                        <span class="font-semibold">Trạng thái:</span>
                        <span class="inline-block px-2 py-1 rounded-full text-xs font-medium
                            {{ $category->status == 1 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $category->status == 1 ? 'Hiển thị' : 'Ẩn' }}
                        </span>
                    </div>
                    <div><span class="font-semibold">Ngày tạo:</span> {{ $category->created_at->format('d/m/Y H:i') }}</div>
                    <div><span class="font-semibold">Mô tả:</span> <br><span class="text-gray-600">{{ $category->description }}</span></div>
                </div>

                <div class="flex flex-col items-center">
                    <p class="text-sm font-semibold text-gray-600 mb-2">Ảnh danh mục:</p>
                    @if($category->image)
                        <img src="{{ asset('images/category/' . $category->image) }}"
                             alt="{{ $category->name }}"
                             class="w-64 h-64 object-cover rounded-lg border shadow-lg">
                    @else
                        <div class="text-gray-400 italic">Không có ảnh</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layout-admin>
