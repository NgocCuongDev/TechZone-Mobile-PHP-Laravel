<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                Chỉnh sửa danh mục
            </h2>
            <div>
                <a href="{{ route('user.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>

        @push('scripts')
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const input = document.querySelector('input[name="thumbnail"]');
                    const preview = document.getElementById('avatarPreview');
                    input.addEventListener('change', function() {
                        const file = this.files[0];
                        if (file) {
                            preview.src = URL.createObjectURL(file);
                            preview.classList.remove('hidden');
                        }
                    });
                });
            </script>
        @endpush

        <section class="py-12 bg-gradient-to-br from-blue-50 to-white min-h-screen">
            <div class="max-w-5xl mx-auto bg-white shadow-xl rounded-3xl p-10">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-10">✨ Thêm Người Dùng Mới ✨</h2>
                <form action="{{ route('user.update', ['user' => $user->id]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Username --}}
                        <div>
                            <label class="block font-semibold mb-1">👤 Username</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}"
                                class="w-full border rounded-xl px-4 py-3 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition">
                            @error('username')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div>
                            <label class="block font-semibold mb-1">🔒 Password</label>
                            <input type="password" name="password" value="{{ old('password', $user->password) }}"
                                class="w-full border rounded-xl px-4 py-3 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition">
                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Fullname --}}
                        <div>
                            <label class="block font-semibold mb-1">📝 Họ và tên</label>
                            <input type="text" name="fullname" value="{{ old('fullname', $user->fullname) }}"
                                class="w-full border rounded-xl px-4 py-3 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition">
                            @error('fullname')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Gender --}}
                        <div>
                            <label class="block font-semibold mb-1">🚻 Giới tính</label>
                            <select name="gende"
                                class="w-full border rounded-xl px-4 py-3 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition">
                                <option value="">-- Chọn giới tính --</option>
                                <option value="Nam" {{ old('gende', $user->gende) == 'Nam' ? 'selected' : '' }}>Nam</option>
                                <option value="Nữ" {{ old('gende', $user->gende) == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                                <option value="Khác" {{ old('gende', $user->gende) == 'Khác' ? 'selected' : '' }}>Khác</option>
                            </select>
                            @error('gende')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Thumbnail --}}
                        <div>
                            <label class="block font-semibold mb-1">🖼️ Ảnh đại diện</label>
                            <input type="file" name="thumbnail"
                                class="w-full border rounded-xl px-4 py-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition">
                            <img id="avatarPreview" class="mt-3 h-20 w-20 rounded-full object-cover hidden" />
                            @error('thumbnail')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block font-semibold mb-1">📧 Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                class="w-full border rounded-xl px-4 py-3 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label class="block font-semibold mb-1">📱 Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                class="w-full border rounded-xl px-4 py-3 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Address --}}
                        <div class="md:col-span-2">
                            <label class="block font-semibold mb-1">🏠 Địa chỉ</label>
                            <textarea name="address" rows="3"
                                class="w-full border rounded-xl px-4 py-3 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Roles --}}
                        <div>
                            <label class="block font-semibold mb-1">🧑‍💼 Vai trò</label>
                            <select name="roles"
                                class="w-full border rounded-xl px-4 py-3 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition">
                                <option value="customer" {{ old('roles', $user->roles) == 'customer' ? 'selected' : '' }}>Khách hàng
                                </option>
                                <option value="admin" {{ old('roles', $user->roles) == 'admin' ? 'selected' : '' }}>Quản trị
                                </option>
                            </select>
                            @error('roles')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block font-semibold text-gray-700 mb-2">👁️ Trạng thái</label>
                            <select name="status"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition">
                                <option value="1" {{ old('status', $user->status) == 1 ? 'selected' : '' }}>✅ Hiện</option>
                                <option value="0" {{ old('status', $user->status) == 0 ? 'selected' : '' }}>🚫 Ẩn</option>
                            </select>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="md:col-span-2 flex justify-center pt-6">
                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-blue-600 text-white text-lg font-semibold px-6 py-3 rounded-full shadow-lg hover:bg-blue-700 transition duration-300">
                        <span role="img" aria-label="floppy">💾</span>
                        <span>Cập Nhật Người Dùng</span>
                    </button>
                </div>
                </form>
            </div>
        </section>
    </section>
</x-layout-admin>
