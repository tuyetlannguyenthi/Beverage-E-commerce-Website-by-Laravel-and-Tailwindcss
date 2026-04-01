<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    function index(){
        $user = session()->get('user_site');
        if(!$user){
            return redirect()->route('site.login');
        }
        $orders = Order::where('user_id', $user['id'] ?? 0)
            ->orderBy('created_at','desc')
            ->withCount('details')
            ->get();

        // compute totals
        foreach ($orders as $order) {
            $order->subtotal = $order->details->sum(fn($d) => $d->price * $d->qty);
            $order->shipping = 30000;
            $order->total = $order->subtotal + $order->shipping;
        }
        return view('frontend.orders.index', compact('orders'));
    }
    function detail($id) {
        $user = session()->get('user_site');
        if(!$user){
            return redirect()->route('site.login');
        }
        $order = Order::where('id', $id)
            ->where('user_id', $user['id'] ?? 0)
            ->with(['details.product'])
            ->firstOrFail();
        $order->subtotal = $order->details->sum(fn($d) => $d->price * $d->qty);
        $order->shipping = 30000;
        $order->total = $order->subtotal + $order->shipping;
        return view('frontend.orders.show', compact('order'));
    }
}
