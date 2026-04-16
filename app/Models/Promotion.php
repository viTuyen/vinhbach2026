<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'name',
        'conditions',
        'promo_type',
        'start_date',
        'end_date',
        'n_orders',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'n_orders' => 'integer',
        ];
    }

    public function isExpired(): bool
    {
        if ($this->promo_type === 'date_range' && $this->end_date) {
            return $this->end_date->isPast();
        }

        return false;
    }

    public function scopeVisible($query)
    {
        return $query->where('status', 'active')
            ->where(function ($q) {
                $q->where('promo_type', '!=', 'date_range')
                    ->orWhereNull('end_date')
                    ->orWhere('end_date', '>=', now()->toDateString());
            });
    }

    public function getTimeLabelAttribute(): string
    {
        return match ($this->promo_type) {
            'date_range' => ($this->start_date ? $this->start_date->format('d/m/Y') : '') . ' – ' . ($this->end_date ? $this->end_date->format('d/m/Y') : 'không giới hạn'),
            'n_orders' => $this->n_orders ? "{$this->n_orders} đơn hàng đầu tiên" : 'Số lượng có hạn',
            'while_supplies' => 'Trong khi còn quà',
            default => '',
        };
    }
}
