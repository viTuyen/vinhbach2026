<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'button_type',
        'button_category_id',
        'button_product_id',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function buttonCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'button_category_id');
    }

    public function buttonProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'button_product_id');
    }

    public function getImageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        // Stored via Storage::disk('public') → /storage/...
        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->image);
    }

    public function getButtonUrl(): string
    {
        return match ($this->button_type) {
            'order' => $this->buttonCategory
                ? route('products.index', ['category' => $this->buttonCategory->slug])
                : route('products.index'),
            'explore' => $this->buttonProduct
                ? route('products.show', $this->buttonProduct->slug)
                : route('products.index'),
            'promotion' => route('promotions.index'),
            default => '#',
        };
    }

    public function getButtonLabel(): string
    {
        return match ($this->button_type) {
            'order' => 'Đặt hàng ngay',
            'explore' => 'Khám phá ngay',
            'promotion' => 'Xem ưu đãi',
            default => '',
        };
    }
}
