<x-layout-admin>
    <x-slot:title>Chi tiết chủ đề</x-slot:title>

    <div class="container mx-auto px-6 py-10">
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
            <div class="flex items-center justify-between mb-6 border-b pb-4">
                <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" stroke-width="1.5"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Thông tin chi tiết chủ đề
                </h1>
                <div class="flex gap-2">
                    <a href="{{ route('topic.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 font-semibold rounded hover:bg-gray-300 transition">
                        ← Quay lại
                    </a>
                    <a href="{{ route('topic.edit', $topic->id) }}"
                       class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white font-semibold rounded hover:bg-yellow-600 transition">
                        ✏️ Sửa
                    </a>
                    <form method="POST" action="{{ route('topic.delete', $topic->id) }}"
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white font-semibold rounded hover:bg-red-700 transition">
                            🗑️ Xóa
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 text-base">
                <div class="space-y-3">
                    <p><span class="font-medium">🧾 Tên chủ đề:</span> {{ $topic->name }}</p>
                    <p><span class="font-medium">🔗 Slug:</span> {{ $topic->slug }}</p>
                    <p><span class="font-medium">📊 Thứ tự hiển thị:</span> {{ $topic->sort_order }}</p>
                    <p><span class="font-medium">📝 Mô tả:</span> {{ $topic->description }}</p>
                </div>

                <div class="space-y-3">
                    <p>
                        <span class="font-medium">📌 Trạng thái:</span>
                        <span class="ml-1 px-3 py-1 rounded-full text-white text-sm font-semibold
                            {{ $topic->status == 1 ? 'bg-green-600' : 'bg-red-600' }}">
                            {{ $topic->status == 1 ? 'Hiển thị' : 'Ẩn' }}
                        </span>
                    </p>
                    <p><span class="font-medium">👤 Tạo bởi:</span> {{ $topic->created_by }}</p>
                    <p><span class="font-medium">🛠️ Cập nhật bởi:</span> {{ $topic->updated_by }}</p>
                    <p><span class="font-medium">📅 Ngày tạo:</span> {{ $topic->created_at->format('d/m/Y H:i') }}</p>
                    <p><span class="font-medium">⏰ Ngày cập nhật:</span> {{ $topic->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layout-admin>
