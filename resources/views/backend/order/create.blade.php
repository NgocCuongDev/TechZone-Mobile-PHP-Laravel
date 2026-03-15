<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                Thêm danh mục
            </h2>
            <div>
                <a href="{{ route('order.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>

        <section>
            <div class="max-w-5xl mx-auto p-10 bg-white rounded-2xl shadow-xl mt-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-8 flex justify-center border-b pb-4">🧾 Thêm Đơn Hàng</h2>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-300 text-red-700 rounded-lg">
                        <strong class="font-semibold">Lỗi nhập liệu:</strong>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('order.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Tên khách hàng -->
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Tên khách hàng</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                required>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                required>
                        </div>

                        <!-- Số điện thoại -->
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                required>
                        </div>

                        <!-- Trạng thái -->
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-700">Trạng thái</label>
                            <select name="status"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
                                required>
                                <option value="">-- Chọn trạng thái --</option>
                                <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>🆕 Mới</option>
                                <option value="2" {{ old('status') == 2 ? 'selected' : '' }}>🔄 Đang xử lý</option>
                                <option value="3" {{ old('status') == 3 ? 'selected' : '' }}>✅ Hoàn thành</option>
                            </select>
                        </div>
                    </div>

                    <!-- Địa chỉ -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Địa chỉ</label>
                        <textarea name="address" rows="4"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400" required>{{ old('address') }}</textarea>
                    </div>

                    <!-- Nút lưu -->
                    <div class="flex justify-center">
                        <button type="submit"
                            class="bg-blue-600 text-white font-semibold px-8 py-3 rounded-lg hover:bg-blue-700 transition-all duration-200 shadow-md">
                            💾 Lưu Đơn Hàng
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </section>
</x-layout-admin>
