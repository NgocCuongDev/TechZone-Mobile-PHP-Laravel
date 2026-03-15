<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                Chỉnh sửa danh mục
            </h2>
            <div>
                <a href="{{ route('contact.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>

        <section class="py-16 px-4 bg-gradient-to-tr from-gray-100 to-white min-h-screen">
            <div
                class="max-w-6xl mx-auto bg-white/90 backdrop-blur-lg p-12 rounded-3xl shadow-2xl border border-gray-200">
                <h2 class="text-5xl font-extrabold text-gray-800 mb-12 flex justify-center gap-3">
                    📩 <span>Thêm Liên Hệ Mới</span>
                </h2>

                {{-- Hiển thị lỗi --}}
                @if ($errors->any())
                    <div class="mb-10 p-6 bg-red-50 border border-red-300 text-red-700 rounded-xl shadow-sm">
                        <strong class="block text-lg font-semibold mb-2">⚠️ Có lỗi xảy ra:</strong>
                        <ul class="list-disc list-inside text-base space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.update', ['contact' => $contact->id]) }}" method="POST" class="space-y-10">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        {{-- Họ tên --}}
                        <div class="relative">
                            <label class="block text-lg font-medium text-gray-700 mb-2">Họ tên <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $contact->name) }}" placeholder="Nhập họ tên"
                                class="w-full pl-4 pr-4 py-3 border border-gray-300 rounded-2xl text-base shadow-inner focus:ring-2 focus:ring-blue-500 focus:outline-none
                        {{ $errors->has('name') ? 'ring-1 ring-red-300' : '' }}"
                                required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-500 italic">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', $contact->email) }}"
                                placeholder="example@gmail.com"
                                class="w-full pl-4 pr-4 py-3 border border-gray-300 rounded-2xl text-base shadow-inner focus:ring-2 focus:ring-blue-500 focus:outline-none
                        {{ $errors->has('email') ? 'ring-1 ring-red-300' : '' }}">
                            @error('email')
                                <p class="mt-1 text-sm text-red-500 italic">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Số điện thoại --}}
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $contact->phone) }}"
                                placeholder="Nhập số điện thoại"
                                class="w-full pl-4 pr-4 py-3 border border-gray-300 rounded-2xl text-base shadow-inner focus:ring-2 focus:ring-blue-500 focus:outline-none
                        {{ $errors->has('phone') ? 'ring-1 ring-red-300' : '' }}">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-500 italic">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tiêu đề --}}
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Tiêu đề</label>
                            <input type="text" name="title" value="{{ old('title', $contact->title) }}" placeholder="Nhập tiêu đề"
                                class="w-full pl-4 pr-4 py-3 border border-gray-300 rounded-2xl text-base shadow-inner focus:ring-2 focus:ring-blue-500 focus:outline-none
                        {{ $errors->has('title') ? 'ring-1 ring-red-300' : '' }}">
                            @error('title')
                                <p class="mt-1 text-sm text-red-500 italic">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Trả lời liên hệ --}}
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Trả lời liên hệ</label>
                            <select name="reply_id"
                                class="w-full px-4 py-3 border border-gray-300 rounded-2xl bg-white shadow-inner text-base focus:outline-none focus:ring-2 focus:ring-blue-500
                        {{ $errors->has('reply_id') ? 'ring-1 ring-red-300' : '' }}">
                                <option value="">-- Chọn liên hệ để trả lời --</option>
                                @foreach ($contacts as $contact)
                                    <option value="{{ $contact->id }}"
                                        {{ old('reply_id', $contact->reply_id) == $contact->id ? 'selected' : '' }}>
                                        {{ $contact->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('reply_id')
                                <p class="mt-1 text-sm text-red-500 italic">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Trạng thái --}}
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Trạng thái</label>
                            <select name="status"
                                class="w-full px-4 py-3 border border-gray-300 rounded-2xl bg-white shadow-inner text-base focus:outline-none focus:ring-2 focus:ring-blue-500
                        {{ $errors->has('status') ? 'ring-1 ring-red-300' : '' }}">
                                <option value="1" {{ old('status', $contact->status, '1') == '1' ? 'selected' : '' }}>Hiển thị
                                </option>
                                <option value="0" {{ old('status', $contact->status) == '0' ? 'selected' : '' }}>Ẩn</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-500 italic">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Nội dung --}}
                    <div>
                        <label class="block text-lg font-medium text-gray-700 mb-2">Nội dung</label>
                        <textarea name="content" rows="5" placeholder="Nhập nội dung liên hệ..."
                            class="w-full px-5 py-4 border border-gray-300 rounded-2xl text-base shadow-inner focus:ring-2 focus:ring-blue-500 focus:outline-none
                    {{ $errors->has('content') ? 'ring-1 ring-red-300' : '' }}">{{ old('content', $contact->content) }}</textarea>
                        @error('content')
                            <p class="mt-1 text-sm text-red-500 italic">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Gửi --}}
                    <div class="flex justify-center">
                        <button type="submit"
                            class="inline-flex items-center gap-3 bg-blue-600 text-white text-lg font-semibold px-8 py-4 rounded-2xl hover:bg-blue-700 transition-all duration-300 shadow-md">
                            💾 <span class="whitespace-nowrap">Cập Nhật Liên Hệ</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </section>
</x-layout-admin>
