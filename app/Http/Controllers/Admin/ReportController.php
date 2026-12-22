<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\OrderItem;
use App\Models\Category;
use App\Models\MenuOption;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Services\ReportService;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index(Request $request)
    {
        $report = $this->reportService->generateReport($request);

        // Kirim semua data yang diperlukan ke view
        return view('admin.reports.index', [
            'start' => $report['start'],
            'end' => $report['end'],
            'totalOrders' => $report['totalOrders'],
            'totalRevenue' => $report['totalRevenue'],
            'orders' => $report['orders'],
        ]);
    }
}





