<x-layout-site>
    <x-slot:title>Giới thiệu</x-slot:title>

    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-[#0f172a] via-[#1e293b] to-[#334155] text-white py-32 overflow-hidden">
        <div class="container mx-auto px-6 text-center z-10 relative">
            <h1 class="text-5xl md:text-6xl font-extrabold leading-tight tracking-tight font-serif mb-6 drop-shadow-lg">
                Giới thiệu về <span class="text-yellow-400">NNC Shop</span>
            </h1>
            <p class="text-xl md:text-2xl max-w-3xl mx-auto text-white/80 font-light leading-relaxed">
                Chúng tôi kiến tạo trải nghiệm công nghệ hiện đại, tối giản và đẳng cấp – nơi mỗi sản phẩm là một tuyên ngôn của tương lai.
            </p>
        </div>
        <div class="absolute inset-0 bg-noise opacity-[0.03] z-0"></div>
    </section>

    {{-- About Section --}}
    <section class="bg-white py-24">
        <div class="container mx-auto px-6 md:px-12 text-center">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Chúng tôi là ai?</h2>
            <p class="text-lg md:text-xl max-w-4xl mx-auto text-gray-600 leading-relaxed">
                <span class="font-semibold text-indigo-700">NNC Shop</span> là nền tảng bán lẻ công nghệ đột phá, chuyên cung cấp các sản phẩm <strong>smartphone, laptop, thiết bị nhà thông minh</strong> với chất lượng quốc tế. Chúng tôi không chỉ bán hàng – chúng tôi mang đến trải nghiệm sống hiện đại.
            </p>
        </div>
    </section>

    {{-- Features --}}
    <section class="bg-gradient-to-br from-gray-100 via-white to-gray-50 py-24">
        <div class="container mx-auto px-6 md:px-12">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-14">Tại sao chọn chúng tôi?</h2>
            <div class="grid md:grid-cols-3 gap-10">
                @foreach([
                    ['icon' => 'fas fa-crown', 'title' => 'Thiết kế chuẩn quốc tế', 'desc' => 'Giao diện UX/UI hiện đại, tối ưu trải nghiệm trên mọi thiết bị.'],
                    ['icon' => 'fas fa-bolt', 'title' => 'Hiệu suất cực nhanh', 'desc' => 'Tốc độ tải nhanh, bảo mật cao và công nghệ mới nhất.'],
                    ['icon' => 'fas fa-headset', 'title' => 'Hỗ trợ tận tâm 24/7', 'desc' => 'Chúng tôi đồng hành cùng bạn mọi lúc, mọi nơi.']
                ] as $item)
                    <div class="group bg-white/60 backdrop-blur-lg rounded-3xl shadow-xl p-8 text-center hover:-translate-y-1 hover:shadow-2xl transition-all duration-300">
                        <i class="{{ $item['icon'] }} text-5xl text-indigo-600 mb-5"></i>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $item['title'] }}</h3>
                        <p class="text-gray-500">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="bg-white py-20">
        <div class="container mx-auto px-6 md:px-12 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-10">Con số ấn tượng</h2>
            <div class="grid md:grid-cols-4 gap-10">
                @foreach([
                    ['title' => '150+', 'desc' => 'Sản phẩm công nghệ mới nhất'],
                    ['title' => '10+', 'desc' => 'Năm kinh nghiệm thị trường'],
                    ['title' => '500+', 'desc' => 'Khách hàng hài lòng'],
                    ['title' => '24/7', 'desc' => 'Hỗ trợ kỹ thuật toàn diện'],
                ] as $stat)
                    <div>
                        <h3 class="text-5xl font-extrabold text-indigo-600 drop-shadow-md">{{ $stat['title'] }}</h3>
                        <p class="mt-3 text-gray-600">{{ $stat['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Team --}}
    <section class="bg-gray-100 py-24">
        <div class="container mx-auto px-6 md:px-12 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-12">Đội ngũ lãnh đạo</h2>
            <div class="grid md:grid-cols-3 gap-10">
                @foreach([
                    ['name' => 'Nguyễn Ngọc Cường', 'role' => 'CEO', 'img' => 'images/image_infor.png'],
                    ['name' => 'Trần Thị B', 'role' => 'CTO', 'img' => 'images/image_infor.png'],
                    ['name' => 'Lê Văn C', 'role' => 'UX Lead', 'img' => 'images/image_infor.png']
                ] as $member)
                    <div class="text-center">
                        <div class="overflow-hidden rounded-full w-32 h-32 mx-auto mb-4 ring-4 ring-indigo-500 shadow-lg">
                            <img src="{{ asset($member['img']) }}" alt="{{ $member['name'] }}" class="object-cover w-full h-full">
                        </div>
                        <h4 class="text-xl font-bold text-gray-800">{{ $member['name'] }}</h4>
                        <p class="text-gray-500">{{ $member['role'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Call to Action --}}
    <section class="bg-indigo-700 py-24 text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Bạn đã sẵn sàng bước vào kỷ nguyên công nghệ mới?</h2>
            <p class="text-lg mb-8 text-white/80">Đừng bỏ lỡ cơ hội trải nghiệm sự khác biệt cùng TênTrangWeb.</p>
            <a href="{{ route('view.contact') }}" class="inline-block bg-yellow-400 text-indigo-900 font-bold py-3 px-8 rounded-full hover:bg-yellow-300 transition shadow-lg">
                Liên hệ ngay
            </a>
        </div>
    </section>
</x-layout-site>
