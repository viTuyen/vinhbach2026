<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'original_price',
        'image',
        'rating',
        'reviews',
        'is_hot',
        'is_new',
        'discount',
        'is_featured',
        'stock',
        'description',
        'ingredients',
        'usage',
        'contact_only',
        'images',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'original_price' => 'integer',
            'rating' => 'integer',
            'reviews' => 'integer',
            'discount' => 'integer',
            'is_hot' => 'boolean',
            'is_new' => 'boolean',
            'is_featured' => 'boolean',
            'contact_only' => 'boolean',
            'stock' => 'integer',
            'images' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->image);
    }

    /** @return string[] */
    public function getImageUrls(): array
    {
        $urls = [];
        if ($this->image) {
            $urls[] = $this->getImageUrl();
        }
        foreach ($this->images ?? [] as $path) {
            if (str_starts_with($path, 'http')) {
                $urls[] = $path;
            } else {
                $urls[] = \Illuminate\Support\Facades\Storage::disk('public')->url($path);
            }
        }

        return $urls;
    }
}
