<x-layout-site>
    <x-slot:title>Liên hệ</x-slot:title>

    <x-slot:header>
        <link rel="stylesheet" href="{{ asset('css/layoutsite.css') }}">
    </x-slot:header>

    <x-slot:footer>
        <script src="{{ asset('js/layoutsite.js') }}"></script>
    </x-slot:footer>

    <div class="min-h-screen bg-gradient-to-tr from-sky-200 to-sky-50 flex flex-col items-center justify-center px-6 py-10 space-y-10">
        {{-- Thông tin liên hệ + Google Map --}}
        <div class="w-full max-w-4xl bg-white p-8 rounded-2xl shadow-lg flex flex-col md:flex-row gap-8">
            <div class="flex-1 space-y-4">
                <h2 class="text-2xl font-bold text-sky-800">📞 Thông tin liên hệ</h2>
                <p><strong>🏠 Địa chỉ:</strong> 123 Đường Nguyễn Huệ, Quận 1, TP.HCM</p>
                <p><strong>📧 Email:</strong> nncshop@example.com</p>
                <p><strong>📱 Điện thoại:</strong> 0123 456 789</p>
            </div>
            <div class="flex-1">
                <iframe class="w-full h-64 rounded-xl"
                    src="https://www.google.com/maps/embed?pb=..." 
                    allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>

        {{-- Form liên hệ --}}
        <div class="w-full max-w-2xl bg-[#e2e8f0] p-10 rounded-3xl shadow-2xl">
            <h1 class="text-4xl font-bold text-center text-sky-800 mb-6">📬 Liên hệ với chúng tôi</h1>

            @if(session('success'))
                <p class="text-green-600 text-center font-medium mb-4">
                    {{ session('success') }}
                </p>
            @endif

            @if ($errors->any())
                <div class="text-red-600 text-center mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                @csrf

                <div class="floating-label relative">
                    <input type="text" id="name" name="name" required placeholder=" "
                        class="peer w-full bg-transparent border-b-2 border-gray-400 text-gray-800 placeholder-transparent px-4 pt-6 pb-2 focus:outline-none focus:border-sky-600" />
                    <label for="name" class="absolute left-4 top-2 text-gray-600 text-sm transition-all">👤 Họ và tên</label>
                </div>

                <div class="floating-label relative">
                    <input type="email" id="email" name="email" required placeholder=" "
                        class="peer w-full bg-transparent border-b-2 border-gray-400 text-gray-800 placeholder-transparent px-4 pt-6 pb-2 focus:outline-none focus:border-sky-600" />
                    <label for="email" class="absolute left-4 top-2 text-gray-600 text-sm transition-all">📧 Email</label>
                </div>

                <div class="floating-label relative">
                    <input type="text" id="subject" name="subject" required placeholder=" "
                        class="peer w-full bg-transparent border-b-2 border-gray-400 text-gray-800 placeholder-transparent px-4 pt-6 pb-2 focus:outline-none focus:border-sky-600" />
                    <label for="subject" class="absolute left-4 top-2 text-gray-600 text-sm transition-all">📝 Tiêu đề</label>
                </div>

                <div class="floating-label relative">
                    <textarea id="message" name="message" rows="5" required placeholder=" "
                        class="peer w-full bg-transparent border-b-2 border-gray-400 text-gray-800 placeholder-transparent px-4 pt-6 pb-2 resize-none focus:outline-none focus:border-sky-600"></textarea>
                    <label for="message" class="absolute left-4 top-2 text-gray-600 text-sm transition-all">💬 Nội dung</label>
                </div>

                <div class="text-center pt-2">
                    <button type="submit"
                        class="w-full md:w-auto bg-sky-600 hover:bg-sky-700 text-white font-semibold px-6 py-3 rounded-xl shadow-md hover:shadow-xl transition-all duration-300">
                        🚀 Gửi liên hệ
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout-site>
