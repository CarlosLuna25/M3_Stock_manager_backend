<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MaterialResource;
use App\Models\Material;
use Illuminate\Http\JsonResponse;

class InventorySummaryController extends Controller
{
    /**
     * Valor total del inventario (suma de cantidad × costo por material).
     * Materiales críticos (stock < min_stock).
     */
    public function index(): JsonResponse
    {
        $totalValue = Material::query()
            ->selectRaw('SUM(stock * price) as total')
            ->value('total') ?? 0;

        $criticalMaterials = Material::query()
            ->with('category')
            ->critical()
            ->active()
            ->orderByRaw('(min_stock - stock) DESC')
            ->get();

        return response()->json([
            'total_value' => round((float) $totalValue, 2),
            'critical_count' => $criticalMaterials->count(),
            'critical_materials' => MaterialResource::collection($criticalMaterials),
        ]);
    }
}
