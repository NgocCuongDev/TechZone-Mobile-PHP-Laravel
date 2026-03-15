<?php

namespace App\View\Components;

use App\Models\Menu;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MainMenuItem extends Component
{
    /**
     * Create a new component instance.
     */
    public $menu_item = null;
    public function __construct($menuitem)
    {
        $this->menu_item = $menuitem;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $menu = $this->menu_item;
         $args = [
            ['parent_id', '=', $menu->id],
            ['position', '=', 'mainmenu'],
            ['status', '=', 1],
        ];
        $mainmenu = Menu::where($args)->orderBy('sort_order', 'ASC')->get();
        return view('components.main-menu-item', compact('mainmenu', 'menu'));
    }
}
