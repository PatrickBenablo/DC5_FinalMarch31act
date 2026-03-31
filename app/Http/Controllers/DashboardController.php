<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::with(['products.inventory']);

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('products', function ($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  });
        }

        $suppliers = $query->get();

        $stats = [
            'totalProducts' => Product::count(),
            'totalRevenue' => Product::sum('price'),
            'lowStock' => Product::whereHas('inventory', function ($q) {
                $q->where('quantity', '<', 10);
            })->count(),
        ];

        return Inertia::render('Dashboard', compact('suppliers', 'stats'));
    }
}

