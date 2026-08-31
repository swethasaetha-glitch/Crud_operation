<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the inventory analytics dashboard.
     */
    public function index()
    {
        $totalProducts = Product::count();

        // Calculate total inventory monetary value (price * quantity)
        $totalInventoryValue = Product::selectRaw('SUM(price * quantity) as total')->value('total') ?? 0;

        // Low stock threshold <= 5 (and > 0)
        $lowStockProducts = Product::where('quantity', '>', 0)
            ->where('quantity', '<=', 5)
            ->get();

        // Out of stock (quantity == 0)
        $outOfStockProducts = Product::where('quantity', 0)->get();

        // Recent 5 products
        $recentProducts = Product::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalInventoryValue',
            'lowStockProducts',
            'outOfStockProducts',
            'recentProducts'
        ));
    }
}
