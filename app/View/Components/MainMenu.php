<?php

namespace App\View\Components;

use App\Models\Menu;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MainMenu extends Component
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
            ['parent_id', '=', 0],
            ['position', '=', 'mainmenu'],
            ['status', '=', 1],
        ];
        $mainmenu = Menu::where($args)->orderBy('sort_order', 'ASC')->get();
        return view('components.main-menu', compact('mainmenu'));
    }
}
