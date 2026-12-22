<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    
    public function index()
    {
        $orders = Order::with('items.menu.category')->orderBy('created_at', 'desc')->get();
        $totalOrders = $orders->count();
        return view('admin.orders.index', compact('orders', 'totalOrders'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:waiting,pending,processing,done',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('admin.orders.index')->with('success', 'Status pesanan diperbarui.');
    }




}
