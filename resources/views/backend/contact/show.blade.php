<x-layout-admin>
    <x-slot:title>Chi tiết liên hệ</x-slot:title>

    <div class="max-w-5xl mx-auto px-6 py-8 bg-white shadow-xl rounded-2xl space-y-8">
        <!-- Header -->
        <div class="border-b pb-4">
            <h2 class="text-3xl font-bold text-gray-800">📩 Chi tiết liên hệ từ: 
                <span class="text-indigo-600">{{ $contact->name }}</span>
            </h2>
            <p class="text-sm text-gray-500 mt-1">Mã liên hệ: #{{ $contact->id }}</p>
        </div>

        <!-- Thông tin liên hệ -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 text-sm">
            <div class="space-y-3">
                <p><span class="font-semibold text-gray-900">Họ tên:</span> {{ $contact->name }}</p>
                <p><span class="font-semibold text-gray-900">Email:</span> {{ $contact->email }}</p>
                <p><span class="font-semibold text-gray-900">Số điện thoại:</span> {{ $contact->phone }}</p>
                <p><span class="font-semibold text-gray-900">Tiêu đề:</span> {{ $contact->title }}</p>
                <p><span class="font-semibold text-gray-900">Nội dung:</span> <br>
                    <span class="block bg-gray-50 p-3 rounded border">{{ $contact->content }}</span>
                </p>
                <p><span class="font-semibold text-gray-900">Trạng thái:</span>
                    <span class="inline-block px-2 py-1 rounded-full text-xs font-bold 
                        {{ $contact->status == 1 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $contact->status == 1 ? 'Hiển thị' : 'Ẩn' }}
                    </span>
                </p>
            </div>

            <div class="space-y-3">
                <p><span class="font-semibold text-gray-900">User ID:</span> {{ $contact->user_id }}</p>
                <p><span class="font-semibold text-gray-900">Trả lời ID:</span> {{ $contact->reply_id ?? 'Không có' }}</p>
                <p><span class="font-semibold text-gray-900">Người tạo:</span> {{ $contact->created_by }}</p>
                <p><span class="font-semibold text-gray-900">Người cập nhật:</span> {{ $contact->updated_by ?? 'Chưa cập nhật' }}</p>
                <p><span class="font-semibold text-gray-900">Ngày tạo:</span> {{ $contact->created_at->format('d/m/Y H:i') }}</p>
                <p><span class="font-semibold text-gray-900">Ngày cập nhật:</span> {{ $contact->updated_at->format('d/m/Y H:i') }}</p>
                <p><span class="font-semibold text-gray-900">Đã xóa lúc:</span> {{ $contact->deleted_at ?? 'Chưa xóa' }}</p>
            </div>
        </div>

        <!-- Footer actions -->
        <div class="flex justify-between items-center border-t pt-4">
            <a href="{{ route('contact.index') }}"
               class="inline-flex items-center gap-2 bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800 transition text-sm font-semibold">
                ← Quay lại danh sách
            </a>

            {{-- Nếu cần nút trả lời hoặc chỉnh sửa --}}
            <div class="flex gap-2">
                <a href="{{ route('contact.edit', $contact->id) }}"
                   class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition text-sm font-semibold">
                    ✏️ Sửa
                </a>
                <form action="{{ route('contact.destroy', $contact->id) }}" method="POST"
                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa liên hệ này không?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-sm font-semibold">
                        🗑️ Xóa
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout-admin>
