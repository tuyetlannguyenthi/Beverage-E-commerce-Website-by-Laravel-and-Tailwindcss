<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Brand;

class SidebarBrandList extends Component
{
    public function render()
    {
        $brands = Brand::where('status', 1)
                       ->orderBy('sort_order', 'ASC')
                       ->orderBy('id', 'ASC')
                       ->get();

        return view('components.sidebar-brand-list', compact('brands'));
    }
}
