<?php

namespace App\View\Components;

use App\Models\Banner;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Slider extends Component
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
        $args = [
            ['position', '=', 'slideshow'],
            ['status', '=', 1],
        ];
        $banner_list = Banner::where($args)->orderBy('sort_order', 'ASC')->get();
        return view('components.slider', compact('banner_list'));
    }
}
