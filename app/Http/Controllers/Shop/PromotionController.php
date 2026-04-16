<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(): View
    {
        $promotions = Promotion::query()
            ->visible()
            ->orderByDesc('id')
            ->get();

        return view('shop.promotions.index', compact('promotions'));
    }
}
