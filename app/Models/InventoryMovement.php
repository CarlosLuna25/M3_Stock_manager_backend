<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    public const TYPE_ENTRADA = 'entrada';
    public const TYPE_SALIDA = 'salida';
    public const TYPE_TRANSFERENCIA = 'transferencia';
    public const TYPE_AJUSTE = 'ajuste';

    protected $fillable = [
        'type',
        'user_id',
        'project_id',
        'material_id',
        'quantity',
        'unit_cost',
        'note',
        'movement_date',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_cost' => 'decimal:2',
            'movement_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByProject($query, int $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    public function scopeByMaterial($query, int $materialId)
    {
        return $query->where('material_id', $materialId);
    }
}
