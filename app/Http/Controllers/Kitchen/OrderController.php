<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected int $minumanCategoryId;

    public function __construct()
    {
        // Ambil ID kategori "minuman", default 0 jika tidak ada
        $this->minumanCategoryId = Category::whereRaw('LOWER(name) = ?', ['minuman'])->first()?->id ?? 0;
    }



    public function index()
    {
        $minumanCategoryId = Category::whereRaw('LOWER(name) = ?', ['minuman'])->first()?->id ?? 0;

        $orders = Order::with(['items.menu.category', 'table'])->get();

        $filteredOrders = $orders->map(function ($order) use ($minumanCategoryId) {
            $items = $order->items->filter(function ($item) use ($minumanCategoryId) {
                return $item->menu
                    && $item->status !== 'done'
                    && $item->menu->category_id !== $minumanCategoryId;
            });

            $order->setRelation('items', $items);
            return $items->isNotEmpty() ? $order : null;
        })->filter();

        return view('kitchen.orders.index', [
            'orders' => $filteredOrders,
            'title' => 'Dapur',
            'type' => 'kitchen',
        ]);
    }


    public function bar()
    {
        $minumanCategoryId = Category::whereRaw('LOWER(name) = ?', ['minuman'])->first()?->id ?? 0;

        $orders = Order::with(['items.menu.category', 'table'])->get();

        $filteredOrders = $orders->map(function ($order) use ($minumanCategoryId) {
            $items = $order->items->filter(function ($item) use ($minumanCategoryId) {
                return $item->menu
                    && $item->status !== 'done'
                    && $item->menu->category_id === $minumanCategoryId;
            });

            $order->setRelation('items', $items);
            return $items->isNotEmpty() ? $order : null;
        })->filter();

        return view('kitchen.orders.index', [
            'orders' => $filteredOrders,
            'title' => 'Bar',
            'type' => 'bar',
        ]);
    }



    public function serve(Order $order)
    {
        $order->loadMissing('items.menu.category');

        foreach ($order->items as $item) {
            if (
                $item->menu &&
                $item->menu->category_id !== $this->minumanCategoryId &&
                $item->status !== 'done'
            ) {
                $item->update(['status' => 'done']);
            }
        }

        return redirect()->route('kitchen.orders.index')->with('success', 'Pesanan telah disajikan.');
    }


    public function serveBar(Order $order)
    {
        $order->loadMissing('items.menu.category');

        foreach ($order->items as $item) {
            if (
                $item->menu &&
                $item->menu->category_id === $this->minumanCategoryId &&
                $item->status !== 'done'
            ) {
                $item->update(['status' => 'done']);
            }
        }

        return redirect()->route('kitchen.bar.index')->with('success', 'Minuman telah disajikan.');
    }


    public function debugAll()
    {
        $orders = Order::with(['items.menu.category', 'table'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('kitchen.debug', ['orders' => $orders]);
    }
    

}
