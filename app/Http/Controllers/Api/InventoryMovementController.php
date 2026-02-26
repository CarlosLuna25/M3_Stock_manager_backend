<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryMovementRequest;
use App\Http\Resources\InventoryMovementResource;
use App\Models\InventoryMovement;
use App\Models\Material;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class InventoryMovementController extends Controller
{
    /**
     * Listar movimientos (paginado). Filtros: type, material_id, project_id, from_date, to_date.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min((int) $request->input('per_page', 15), 100);
        $query = InventoryMovement::query()
            ->with(['user:id,name,email', 'project:id,name,status', 'material:id,sku,name,unit'])
            ->orderByDesc('movement_date')
            ->orderByDesc('id');

        if ($request->filled('type')) {
            $query->byType($request->input('type'));
        }
        if ($request->filled('material_id')) {
            $query->byMaterial((int) $request->input('material_id'));
        }
        if ($request->filled('project_id')) {
            $query->byProject((int) $request->input('project_id'));
        }
        if ($request->filled('from_date')) {
            $query->whereDate('movement_date', '>=', $request->input('from_date'));
        }
        if ($request->filled('to_date')) {
            $query->whereDate('movement_date', '<=', $request->input('to_date'));
        }

        $movements = $query->paginate($perPage);

        return InventoryMovementResource::collection($movements);
    }

    /**
     * Registrar un movimiento y actualizar stock del material.
     */
    public function store(StoreInventoryMovementRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $movement = DB::transaction(function () use ($data) {
            $material = Material::lockForUpdate()->findOrFail($data['material_id']);
            $quantity = (int) $data['quantity'];
            $unitCost = $data['unit_cost'] ?? $material->price;

            $movement = InventoryMovement::create([
                'type' => $data['type'],
                'user_id' => $data['user_id'],
                'project_id' => $data['project_id'] ?? null,
                'material_id' => $material->id,
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'note' => $data['note'] ?? null,
                'movement_date' => $data['movement_date'],
            ]);

            $newStock = $material->stock + $quantity;
            if ($newStock < 0) {
                throw new \InvalidArgumentException('No hay stock suficiente. Stock actual: ' . $material->stock);
            }
            $material->update(['stock' => $newStock]);

            return $movement->load(['user:id,name,email', 'project', 'material']);
        });

        return (new InventoryMovementResource($movement))->response()->setStatusCode(201);
    }

    /**
     * Ver un movimiento por id.
     */
    public function show(int $id): InventoryMovementResource | JsonResponse
    {
        $movement = InventoryMovement::find($id);
        if (!$movement) {
            return response()->json(['message' => 'Movement not found'], 404);
        }
        return new InventoryMovementResource($movement->fresh());
    }
}
