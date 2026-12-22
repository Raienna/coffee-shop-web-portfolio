<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;


class OrderController extends Controller
{
    // ➤ User submit order dari detail produk
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'note' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $total = collect($request->items)->sum(function ($item) {
            $menu = Menu::find($item['menu_id']);
            return $menu->price * $item['quantity'];
        });

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'note' => $request->note, // disimpan di order
            'total_price' => $total,
        ]);

        foreach ($request->items as $item) {
            $menu = Menu::find($item['menu_id']);
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $menu->id,
                'quantity' => $item['quantity'],
                'subtotal' => $menu->price * $item['quantity'],
            ]);
        }

        return view('user.order.payment', [
            'order' => $order->load('items.menu')
        ]);
    }

    public function create()
    {
        $menus = Menu::where('available', true)->get();
        return view('user.order.create', compact('menus'));
    }



    // ➤ Simulasi klik tombol "Bayar Sekarang"
    public function confirmPayment(Order $order)
    {
        $order->update(['status' => 'waiting']); // status default

        return view('user.order.thankyou', compact('order'));
    }
}
