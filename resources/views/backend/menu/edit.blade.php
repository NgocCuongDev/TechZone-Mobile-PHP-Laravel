<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                Chỉnh sửa danh mục
            </h2>
            <div>
                <a href="{{ route('menu.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>

        <section class="py-16 bg-gradient-to-br from-gray-50 via-white to-gray-100 min-h-screen">
            <div class="max-w-6xl mx-auto bg-white px-10 py-12 rounded-3xl shadow-2xl border border-gray-200">
                <div class="mb-10 flex justify-center gap-4">
                    <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold text-gray-800">Thêm Menu Mới</h1>
                </div>

                @if ($errors->any())
                    <div class="mb-8 bg-red-50 border border-red-300 text-red-700 p-4 rounded-lg shadow-sm">
                        <ul class="list-disc list-inside space-y-1 text-base">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('menu.update', ['menu' => $menu->id]) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @csrf
                    @method('PUT')
                    {{-- Cột trái --}}
                    <div class="space-y-6">
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Tên menu</label>
                            <input type="text" name="name" value="{{ old('name', $menu->name) }}"
                                placeholder="VD: Giới thiệu"
                                class="w-full border border-gray-300 rounded-xl px-5 py-3 text-base shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>

                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Liên kết</label>
                            <input type="text" name="link" value="{{ old('link', $menu->link) }}"
                                placeholder="https://domain.com/page"
                                class="w-full border border-gray-300 rounded-xl px-5 py-3 text-base shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>

                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Loại menu</label>
                            <select name="type"
                                class="w-full border border-gray-300 rounded-xl px-5 py-3 text-base shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                @foreach (['custom', 'category', 'brand', 'topic', 'page'] as $type)
                                    <option value="{{ $type }}" {{ old('type', $menu->type) == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Cột phải --}}
                    <div class="space-y-6">
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Vị trí hiển thị</label>
                            <select name="position"
                                class="w-full border border-gray-300 rounded-xl px-5 py-3 text-base shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <option value="mainmenu" {{ old('position', $menu->position) == 'mainmenu' ? 'selected' : '' }}>Main Menu
                                </option>
                                <option value="footermenu" {{ old('position', $menu->position) == 'footermenu' ? 'selected' : '' }}>
                                    Footer Menu</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Table ID (nếu là category,
                                brand...)</label>
                            <input type="number" name="table_id" value="{{ old('table_id', $menu->table_id) }}" placeholder="VD: 5"
                                class="w-full border border-gray-300 rounded-xl px-5 py-3 text-base shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-lg font-medium text-gray-700 mb-2">Thứ tự</label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', $menu->sort_order, 0) }}"
                                    class="w-full border border-gray-300 rounded-xl px-5 py-3 text-base shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                            <div>
                                <label class="block text-lg font-medium text-gray-700 mb-2">Menu cha</label>
                                <input type="number" name="parent_id" value="{{ old('parent_id', $menu->parent_id, 0) }}"
                                    class="w-full border border-gray-300 rounded-xl px-5 py-3 text-base shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Trạng thái</label>
                            <select name="status"
                                class="w-full border border-gray-300 rounded-xl px-5 py-3 text-base shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <option value="1" {{ old('status', $menu->status) == 1 ? 'selected' : '' }}>Hiện</option>
                                <option value="0" {{ old('status', $menu->status) == 0 ? 'selected' : '' }}>Ẩn</option>
                            </select>
                        </div>
                    </div>

                    {{-- Nút lưu --}}
                    <div class="md:col-span-2 flex justify-center">
                        <button type="submit"
                            class="inline-flex items-center gap-3 bg-blue-600 text-white text-lg font-semibold px-8 py-4 rounded-2xl hover:bg-blue-700 transition-all duration-300 shadow-md">
                            💾 <span class="whitespace-nowrap"> Cập Nhật Menu</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </section>
</x-layout-admin>
