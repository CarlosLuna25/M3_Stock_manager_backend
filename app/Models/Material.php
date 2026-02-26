<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'description',
        'category_id',
        'unit',
        'price',
        'stock',
        'min_stock',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'min_stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Materiales con stock actual por debajo del mínimo (críticos).
     */
    public function scopeCritical($query)
    {
        return $query->whereColumn('stock', '<', 'min_stock');
    }

    /**
     * Valor total del inventario de este material (cantidad × costo).
     */
    public function getTotalValueAttribute(): float
    {
        return (float) ($this->stock * $this->price);
    }
}
