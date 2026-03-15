<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Admin Dashboard - Tailwind Laravel Style' }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Custom scrollbar for sidebar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(100, 116, 139, 0.5);
            border-radius: 9999px;
        }
    </style>

</head>

<body class="bg-gray-100 text-gray-900">

    <div class="min-h-screen flex">

        <!-- Left Sidebar -->
        <aside class="basis-2/12 bg-white shadow-md flex flex-col sidebar-scroll overflow-y-auto">
            <!-- Logo -->
            <div class="flex items-center justify-center h-20 border-b border-gray-200">
                <div class="text-2xl font-bold text-indigo-600 uppercase tracking-wide">
                    NNC Admin
                </div>
            </div>

            <!-- Menu -->
            <nav class="flex-1 mt-6 px-4 py-4 bg-white rounded-xl shadow-md">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-tachometer-alt w-5 text-indigo-500"></i>
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('banner.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-image w-5 text-indigo-500"></i>
                            Quản lý Banner
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('brand.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-bold w-5 text-indigo-500"></i>
                            Quản lý Brand
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('category.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-th-list w-5 text-indigo-500"></i>
                            Quản lý Category
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('contact.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-envelope w-5 text-indigo-500"></i>
                            Quản lý Contact
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('menu.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-bars w-5 text-indigo-500"></i>
                            Quản lý Menu
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('order.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-receipt w-5 text-indigo-500"></i>
                            Quản lý Order
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('orderdetail.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-info-circle w-5 text-indigo-500"></i>
                            Quản lý OrderDetail
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('post.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-newspaper w-5 text-indigo-500"></i>
                            Quản lý Post
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('product.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-box w-5 text-indigo-500"></i>
                            Quản lý Product
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('topic.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-comments w-5 text-indigo-500"></i>
                            Quản lý Topic
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('user.index') }}"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-users w-5 text-indigo-500"></i>
                            Quản lý Users
                        </a>
                    </li>

                    <li>
                        <a href="#settings"
                            class="flex items-center gap-3 text-gray-700 hover:bg-indigo-100 hover:text-indigo-600 rounded-lg px-3 py-2 transition-all duration-200">
                            <i class="fas fa-cog w-5 text-indigo-500"></i>
                            Settings
                        </a>
                    </li>
                </ul>
            </nav>

        </aside>

        <!-- Right Content -->
        <main class="basis-10/12 flex flex-col">

            <!-- Header -->
            <header class="flex justify-between items-center bg-white shadow px-6 h-20">

                <!-- Profile Info -->
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/image_infor.png') }}" alt="Profile avatar"
                        class="rounded-full w-10 h-10 object-cover" />
                    <div class="text-gray-700 font-medium">
                        Admin User
                    </div>
                </div>

                <!-- Logout Button -->
                <a href="#logout"
                    class="flex items-center gap-2 text-red-600 hover:text-red-800 font-semibold transition">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>

            </header>
            {{ $slot }}
            <!-- Main Content -->


        </main>

    </div>

    {{ $footer ?? '' }}
    <!-- Toastr JS + script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css" />

    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "timeOut": "3000",
            "positionClass": "toast-top-right"
        };

        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if (session('info'))
            toastr.info("{{ session('info') }}");
        @endif

        @if (session('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif
    </script>


</body>

</html>
