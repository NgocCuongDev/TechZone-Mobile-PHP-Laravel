<x-layout-admin>
    <x-slot:title>Chi tiết Menu</x-slot:title>

    <div class="max-w-5xl mx-auto p-6 bg-white shadow-xl rounded-2xl space-y-8">
        <div class="border-b pb-4">
            <h1 class="text-3xl font-extrabold text-gray-800 flex items-center gap-3">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                Chi tiết Menu: <span class="ml-2 text-blue-700">{{ $menu->name }}</span>
            </h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-gray-700 text-sm">
            <div class="space-y-3">
                <div><strong class="text-gray-900">ID:</strong> {{ $menu->id }}</div>
                <div><strong class="text-gray-900">Tên:</strong> {{ $menu->name }}</div>
                <div><strong class="text-gray-900">Liên kết:</strong> {{ $menu->link }}</div>
                <div>
                    <strong class="text-gray-900">Loại:</strong> 
                    <span class="inline-block px-2 py-1 rounded bg-gray-100 text-xs text-gray-800">{{ $menu->type }}</span>
                </div>
                <div><strong class="text-gray-900">Vị trí hiển thị:</strong> {{ $menu->position }}</div>
                <div><strong class="text-gray-900">Thứ tự:</strong> {{ $menu->sort_order ?? '—' }}</div>
                <div><strong class="text-gray-900">Danh mục cha:</strong> {{ $menu->parent_id ?? 'Không có' }}</div>
                <div><strong class="text-gray-900">Bảng liên kết:</strong> {{ $menu->table_id ?? '—' }}</div>
                <div>
                    <strong class="text-gray-900">Trạng thái:</strong>
                    @if($menu->status == 1)
                        <span class="text-green-600 font-semibold">Hiển thị</span>
                    @else
                        <span class="text-red-600 font-semibold">Ẩn</span>
                    @endif
                </div>
            </div>

            <div class="space-y-3">
                <div><strong class="text-gray-900">Người tạo:</strong> {{ $menu->created_by }}</div>
                <div><strong class="text-gray-900">Ngày tạo:</strong> {{ $menu->created_at }}</div>
                <div><strong class="text-gray-900">Ngày cập nhật:</strong> {{ $menu->updated_at ?? '—' }}</div>
                @if($menu->deleted_at)
                    <div class="text-red-600"><strong>Đã xóa lúc:</strong> {{ $menu->deleted_at }}</div>
                @endif
            </div>
        </div>

        <div class="pt-4 border-t flex flex-wrap gap-3">
            <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-1 px-4 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded transition">
                ← Quay lại danh sách
            </a>
            <a href="{{ route('menu.edit', $menu->id) }}" class="inline-flex items-center gap-1 px-4 py-2 text-sm font-semibold text-white bg-yellow-500 hover:bg-yellow-600 rounded transition">
                ✏️ Chỉnh sửa
            </a>
        </div>
    </div>
</x-layout-admin>
