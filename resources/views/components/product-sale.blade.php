<h2 class="text-3xl font-extrabold text-white mb-4 relative inline-block">
    SẢN PHẨM KHUYẾN MÃI
    <span class="block h-1 bg-red-500 mt-1 w-85"></span>
</h2>
<div id="scrollContainerNew" class="overflow-x-auto scrollbar-hide cursor-grab active:cursor-grabbing select-none">
    <div class="flex space-x-4 min-w-max">
        @foreach ($product_list as $product_row)
            <x-product-card :productrow="$product_row" :type="'sale'" :showPriceSale="true" />
        @endforeach
    </div>
</div>
