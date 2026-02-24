<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Employee;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $now = Carbon::now();
        $month = $now->month;
        $year = $now->year;

        [$monthLabels, $salesSeries, $purchaseSeries] = $this->monthlySeries($now, 6);

        $lowStockItems = Item::orderBy('stock_quantity')
            ->limit(5)
            ->get(['name', 'stock_quantity']);

        $data = [
            'totalItems' => Item::count(),
            'lowStock' => Item::where('stock_quantity', '<=', 5)->count(),
            'totalCustomers' => Contact::where('type', 'customer')->count(),
            'totalSuppliers' => Contact::where('type', 'supplier')->count(),
            'totalEmployees' => Employee::count(),
            'salesThisMonth' => SalesOrder::whereMonth('date', $month)->whereYear('date', $year)->sum('total'),
            'purchasesThisMonth' => PurchaseOrder::whereMonth('date', $month)->whereYear('date', $year)->sum('total'),
            'monthLabels' => $monthLabels,
            'salesSeries' => $salesSeries,
            'purchaseSeries' => $purchaseSeries,
            'lowStockItems' => $lowStockItems,
        ];

        return view('dashboard', $data);
    }

    private function monthlySeries(Carbon $now, int $monthsBack = 6): array
    {
        $labels = collect();
        $sales = collect();
        $purchases = collect();

        for ($i = $monthsBack - 1; $i >= 0; $i--) {
            $start = $now->copy()->subMonths($i)->startOfMonth();
            $end = $now->copy()->subMonths($i)->endOfMonth();

            $labels->push($start->format('M Y'));
            $sales->push(
                SalesOrder::whereBetween('date', [$start, $end])->sum('total')
            );
            $purchases->push(
                PurchaseOrder::whereBetween('date', [$start, $end])->sum('total')
            );
        }

        return [$labels, $sales, $purchases];
    }
}
