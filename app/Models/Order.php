<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'menu_id',
        'customer_name',
        'customer_contact',
        'quantity',
        'unit_price',
        'total_cost',
        'status',
        'notes',
        'order_date',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'order_date' => 'date',
        ];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
