<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(): View
    {
        $promotions = Promotion::query()->orderByDesc('id')->paginate(20);

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create(): View
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        Promotion::query()->create($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Đã tạo ưu đãi.');
    }

    public function edit(Promotion $promotion): View
    {
        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion): RedirectResponse
    {
        $data = $this->validated($request, $promotion);
        $promotion->update($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Đã cập nhật ưu đãi.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        if ($promotion->image && str_starts_with($promotion->image, 'promotions/')) {
            Storage::disk('public')->delete($promotion->image);
        }
        $promotion->delete();

        return redirect()->route('admin.promotions.index')->with('success', 'Đã xóa ưu đãi.');
    }

    private function validated(Request $request, ?Promotion $existing): array
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'conditions' => 'nullable|string',
            'promo_type' => 'required|in:date_range,n_orders,while_supplies',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'n_orders'   => 'nullable|integer|min:1',
            'image'      => 'nullable|image|max:5120',
            'status'     => 'required|in:active,off',
        ]);

        if ($data['promo_type'] !== 'date_range') {
            $data['start_date'] = null;
            $data['end_date']   = null;
        }
        if ($data['promo_type'] !== 'n_orders') {
            $data['n_orders'] = null;
        }

        if ($request->hasFile('image')) {
            if ($existing?->image && str_starts_with($existing->image, 'promotions/')) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $request->file('image')->store('promotions', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
