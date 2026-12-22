<?php
namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\MenuOption;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportService
{
    public function generateReport(Request $request)
    {
        $start = $request->input('start_date') 
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : now()->startOfMonth();

        $end = $request->input('end_date') 
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : now()->endOfMonth();

        // Ambil semua order beserta items dan relasi table/menu
        $orders = Order::with(['items.menu', 'table'])
            ->whereBetween('created_at', [$start, $end])
            ->get();

        // Filter hanya order yang semua item status 'done'
        $doneOrdersCollection = $orders->filter(function ($order) {
            return $order->items->every(fn($item) => $item->status === 'done');
        });

        $totalOrders = $doneOrdersCollection->count();
        $totalRevenue = $doneOrdersCollection->sum('total_price');

        return [
            'start' => $start,
            'end' => $end,
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'orders' => $doneOrdersCollection, // Hanya order done
        ];
    }
}
