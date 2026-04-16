<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealerController extends Controller
{
    public function index(): View
    {
        $dealers = Dealer::query()->orderBy('region')->orderBy('sort_order')->orderBy('name')->paginate(30);

        return view('admin.dealers.index', compact('dealers'));
    }

    public function create(): View
    {
        return view('admin.dealers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Dealer::query()->create($data);

        return redirect()->route('admin.dealers.index')->with('success', 'Đã thêm đại lý.');
    }

    public function edit(Dealer $dealer): View
    {
        return view('admin.dealers.edit', compact('dealer'));
    }

    public function update(Request $request, Dealer $dealer): RedirectResponse
    {
        $data = $this->validated($request);
        $dealer->update($data);

        return redirect()->route('admin.dealers.index')->with('success', 'Đã cập nhật đại lý.');
    }

    public function destroy(Dealer $dealer): RedirectResponse
    {
        $dealer->delete();

        return redirect()->route('admin.dealers.index')->with('success', 'Đã xóa đại lý.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'region' => 'required|in:north,central,south',
            'products_supplied' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
