<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use App\Http\Resources\MaterialResource;
use App\Models\Material;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MaterialController extends Controller
{
    /**
     * Listar materiales (paginado). Filtros: category_id, critical=1, active=1, search.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min((int) $request->input('per_page', 15), 100);
        $query = Material::query()->with('category')->orderBy('name');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }
        if ($request->boolean('critical')) {
            $query->critical();
        }
        if ($request->boolean('active')) {
            $query->active();
        }
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $materials = $query->paginate($perPage);

        return MaterialResource::collection($materials);
    }

    /**
     * Crear material (solo admin).
     */
    public function store(StoreMaterialRequest $request): JsonResponse
    {
        $material = Material::create($request->validated());
        $material->load('category');

        return (new MaterialResource($material))->response()->setStatusCode(201);
    }

    /**
     * Ver un material por id.
     */
    public function show(int $id): MaterialResource | JsonResponse
    {
        $material = Material::findOrFail($id);
        if (!$material) {
            return response()->json(['message' => 'Material not found'], 404);
        }
        $material->load('category');

        return new MaterialResource($material->fresh());
    }

    /**
     * Actualizar material (solo admin; costos y stock según permisos MVP).
     */
    public function update(UpdateMaterialRequest $request, int $id): MaterialResource | JsonResponse
    {
        $material = Material::findOrFail($id);
        if (!$material) {
            return response()->json(['message' => 'Material not found'], 404);
        }
        $material->update($request->validated());
        $material->load('category');

        return new MaterialResource($material->fresh());
    }

    /**
     * Eliminar material (solo admin).
     */
    public function destroy(int $id): JsonResponse
    {
        $material = Material::findOrFail($id);
        $material->delete();

        return response()->json(null, 204);
    }
}
