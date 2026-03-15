<x-layout-admin>
    <x-slot:title>Chi tiết đơn hàng</x-slot:title>

    <div class="p-6 bg-white rounded-2xl shadow-xl">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-3xl font-bold text-blue-700 flex items-center gap-2">
                🧾 <span>Thông tin đơn hàng: {{ $order->name }}</span>
            </h2>
            <span class="text-sm bg-gray-100 px-3 py-1 rounded text-gray-600">
                Mã đơn: #{{ $order->id }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-gray-800">
            {{-- Thông tin khách hàng --}}
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <span class="font-semibold w-36">👤 Khách hàng:</span>
                    <span>{{ $order->name }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-semibold w-36">📧 Email:</span>
                    <span>{{ $order->email }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-semibold w-36">📞 Điện thoại:</span>
                    <span>{{ $order->phone }}</span>
                </div>
                <div class="flex items-start gap-2">
                    <span class="font-semibold w-36">📍 Địa chỉ:</span>
                    <span>{{ $order->address }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-semibold w-36">🚚 Trạng thái:</span>
                    @switch($order->status)
                        @case(0)
                            <span class="text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded">⏳ Chờ xử lý</span>
                            @break
                        @case(1)
                            <span class="text-sm text-green-700 bg-green-100 px-3 py-1 rounded">✅ Đã xử lý</span>
                            @break
                        @case(2)
                            <span class="text-sm text-red-600 bg-red-100 px-3 py-1 rounded">❌ Đã hủy</span>
                            @break
                        @default
                            <span class="text-sm text-gray-400">Không xác định</span>
                    @endswitch
                </div>
            </div>

            {{-- Thông tin quản trị --}}
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <span class="font-semibold w-36">👨‍💻 Người tạo:</span>
                    <span>{{ $order->created_by ?? '—' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-semibold w-36">📅 Ngày tạo:</span>
                    <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="font-semibold w-36">✏️ Cập nhật:</span>
                    <span>{{ $order->updated_at ? $order->updated_at->format('d/m/Y H:i') : '—' }}</span>
                </div>
                @if($order->deleted_at)
                    <div class="flex items-center gap-2 text-red-600">
                        <span class="font-semibold w-36">🗑️ Đã xóa lúc:</span>
                        <span>{{ $order->deleted_at->format('d/m/Y H:i') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="{{ route('order.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg shadow-sm transition flex items-center gap-1">
                ← Quay lại danh sách
            </a>
            <a href="{{ route('order.edit', $order->id) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow-sm transition flex items-center gap-1">
                ✏️ Chỉnh sửa
            </a>
        </div>
    </div>
</x-layout-admin>
