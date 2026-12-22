<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\Tables;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\DB;


class DashboardAdminController extends Controller
{
    public function index()
    {
        // Ringkasan penjualan hari ini
        $todayOrders = Order::whereDate('created_at', now())->with('items')->get();
        $totalRevenue = $todayOrders->sum('total_price');
        $totalOrders = $todayOrders->count();

        // Status meja
        $tables = Tables::all();

        // Recent orders dengan items & menu
        $recentOrders = Order::with(['items.menu', 'table'])
                            ->latest()
                            ->take(10)
                            ->get();
                            

        // Top menu populer (jumlah terjual)
        $topMenu = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_sold'))
                    ->groupBy('menu_id')
                    ->with('menu')
                    ->orderByDesc('total_sold')
                    ->take(5)
                    ->get();

        // Jumlah menu per kategori
        $categories = Category::withCount('menus')->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'tables',
            'recentOrders',
            'topMenu',
            'categories'
        ));
    }

}

