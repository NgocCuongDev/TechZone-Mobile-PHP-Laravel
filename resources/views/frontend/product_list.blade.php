@foreach ($product_list as $product_row)

    <x-product-cart :productrow="$product_row" />
@endforeach
