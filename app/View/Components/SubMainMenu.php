<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Menu;
use Illuminate\View\View;
use Closure;

class SubMainMenu extends Component
{
    public $menu_item;
    public function __construct($menuitem)
    {
        $this->menu_item = $menuitem;
    }

    public function render(): View|Closure|string
    {
        $menu = $this->menu_item;
        
        if (mb_strtolower($menu->name, 'UTF-8') === 'thương hiệu') {
            $brands = \App\Models\Brand::where('status', 1)->orderBy('name', 'ASC')->get();
            $menus = $brands->map(function ($brand) {
                return (object) [
                    'name' => $brand->name,
                    'link' => '/thuong-hieu/' . $brand->slug
                ];
            });
        } else {
            $args = [
                ['status', '=', 1],
                ['position', '=', 'mainmenu'],
                ['parent_id', '=', $menu->id]
            ];
            $menus = Menu::where($args)->orderBy('sort_order', 'DESC')->get();
        }
        
        return view('components.sub-main-menu', compact('menus', 'menu'));
    }
}
