<x-layout-site>
    <x-slot:title>
        Tất cả sản phẩm
    </x-slot:title>
    <section class="bg-gray-50 py-8">
        <div class="container mx-auto px-3 md:px-6">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6 border-b-2 border-gray-200 pb-3">Tất cả sản phẩm
            </h1>

            <div class="flex flex-col md:flex-row gap-6">
                <!-- Sidebar -->
                <aside class="md:basis-3/12 bg-white rounded-2xl shadow-md p-4 space-y-6">
                    <!-- Danh mục -->
                    <x-list-category />
                    <!-- Thương hiệu -->
                    <x-list-brand />
                    
                </aside>

                <!-- Product list -->
                <main class="md:basis-9/12">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-800">Tất cả sản phẩm</h2>
                        <select class="border rounded-lg p-2 text-sm text-gray-600">
                            <option>Sắp xếp: Mới nhất</option>
                            <option>Giá tăng dần</option>
                            <option>Giá giảm dần</option>
                            <option>Bán chạy</option>
                        </select>
                    </div>

                    <div id="showproduct" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @include('frontend.product_list', ['product_list' => $product_list])
                    </div>
                </main>
            </div>
        </div>
    </section>


    {{-- <x-slot:header>
        <link rel="stylesheet" href="{{ asset('css/layoutsite.css') }}">
    </x-slot:header> --}}
    <x-slot:footer>
        <script>
            function LocDuLieu() {
                const list_cat_el = document.querySelectorAll("ul.listcat input");
                const array_cat = [];
                list_cat_el.forEach((el) => {
                    if (el.checked) {
                        array_cat.push(el.value);
                    }
                });
                const strlistcat = JSON.stringify(array_cat);

                const list_brand_el = document.querySelectorAll("ul.listbrand input");
                const array_brand = [];
                list_brand_el.forEach((el) => {
                    if (el.checked) {
                        array_brand.push(el.value);
                    }
                });
                const strlistbrand = JSON.stringify(array_brand);

                $.ajax({
                    url: "{{ route('site.ajaxproduct') }}",
                    type: 'GET',
                    data: {
                        strlistcat: strlistcat,
                        strlistbrand: strlistbrand
                    },
                    success: function(result) {
                        $("#showproduct").html(result);
                    },
                    error: function(result) {
                        console.log(result);
                    }
                });
            }
        </script>
    </x-slot:footer>
</x-layout-site>
