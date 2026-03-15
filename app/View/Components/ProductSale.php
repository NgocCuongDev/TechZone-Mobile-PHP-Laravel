<?php

namespace App\View\Components;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProductSale extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $product_list = Product::where([['status', '=', 1], ['price_sale', '>', 0]])
           ->orderBy('created_at', 'DESC')
           ->limit(15)
           ->get();
        return view('components.product-sale', compact('product_list'));
    }
}
