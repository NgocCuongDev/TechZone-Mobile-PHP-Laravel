<x-layout-admin>
    <x-slot:title>Chi tiết người dùng</x-slot:title>

    <div class="container mx-auto px-6 py-10">
        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden">
            <div class="flex flex-col md:flex-row items-center md:items-start gap-10 p-8">
                <!-- Avatar -->
                <div class="flex-shrink-0">
                    @if ($user->thumbnail)
                        <img src="{{ asset('images/users/' . $user->thumbnail) }}" alt="{{ $user->fullname }}"
                             class="w-48 h-48 object-cover rounded-full border-4 border-blue-500 shadow-lg">
                    @else
                        <div class="w-48 h-48 flex items-center justify-center bg-gray-100 rounded-full border border-gray-300 shadow">
                            <span class="text-gray-400 text-xl italic">No Image</span>
                        </div>
                    @endif
                </div>

                <!-- User Info -->
                <div class="w-full">
                    <h1 class="text-3xl font-extrabold text-gray-800 mb-4 border-b pb-2">Thông tin người dùng</h1>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 text-base">
                        <div class="space-y-2">
                            <p><span class="font-semibold">Họ và tên:</span> {{ $user->fullname }}</p>
                            <p><span class="font-semibold">Tên đăng nhập:</span> {{ $user->username }}</p>
                            <p><span class="font-semibold">Email:</span> {{ $user->email }}</p>
                            <p><span class="font-semibold">Số điện thoại:</span> {{ $user->phone }}</p>
                            <p><span class="font-semibold">Giới tính:</span>
                                {{ $user->gende == 'male' ? 'Nam' : ($user->gende == 'female' ? 'Nữ' : 'Khác') }}
                            </p>
                        </div>
                        <div class="space-y-2">
                            <p><span class="font-semibold">Địa chỉ:</span> {{ $user->address }}</p>
                            <p><span class="font-semibold">Vai trò:</span>
                                <span class="inline-block px-3 py-1 text-sm font-bold rounded-full
                                    {{ $user->roles == 'admin' ? 'bg-indigo-600 text-white' : 'bg-gray-400 text-white' }}">
                                    {{ $user->roles == 'admin' ? 'Quản trị viên' : 'Thành viên' }}
                                </span>
                            </p>
                            <p><span class="font-semibold">Trạng thái:</span>
                                <span class="inline-block px-3 py-1 text-sm font-bold rounded-full 
                                    {{ $user->status == 1 ? 'bg-green-600 text-white' : 'bg-red-600 text-white' }}">
                                    {{ $user->status == 1 ? 'Hoạt động' : 'Tạm khóa' }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Metadata -->
                    <div class="mt-6 text-sm text-gray-500">
                        <p><span class="font-semibold text-gray-600">Tạo bởi (ID):</span> {{ $user->created_by }}</p>
                        <p><span class="font-semibold text-gray-600">Cập nhật bởi (ID):</span> {{ $user->updated_by }}</p>
                        <p><span class="font-semibold text-gray-600">Ngày tạo:</span> {{ $user->created_at->format('d/m/Y H:i') }}</p>
                        <p><span class="font-semibold text-gray-600">Cập nhật gần nhất:</span> {{ $user->updated_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <!-- Back Button -->
                    <div class="mt-8">
                        <a href="{{ route('user.index') }}"
                           class="inline-flex items-center px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 19l-7-7 7-7" />
                            </svg>
                            Quay lại danh sách
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout-admin>
