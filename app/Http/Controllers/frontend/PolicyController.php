<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    /**
     * Display the returns/exchange policy page
     */
    public function returns()
    {
        return view('frontend.pages.returns', [
            'title' => 'Chính sách Đổi trả',
        ]);
    }

    /**
     * Display the security/privacy policy page
     */
    public function security()
    {
        return view('frontend.pages.security', [
            'title' => 'Chính sách Bảo mật',
        ]);
    }

    /**
     * Display the shopping guide page
     */
    public function shoppingGuide()
    {
        return view('frontend.pages.shopping-guide', [
            'title' => 'Hướng dẫn Mua hàng',
        ]);
    }
}
