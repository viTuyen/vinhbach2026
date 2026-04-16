<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $productCount = Product::query()->count();
        $orderCount = Order::query()->count();

        return view('admin.dashboard', compact('productCount', 'orderCount'));
    }
}
