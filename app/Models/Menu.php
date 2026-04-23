<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price_per_kg',
        'stock_kg',
        'origin',
        'description',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price_per_kg' => 'decimal:2',
            'stock_kg' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
