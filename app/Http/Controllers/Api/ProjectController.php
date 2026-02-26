<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    /**
     * Listar proyectos (paginado). Filtros: status, active=1.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min((int) $request->input('per_page', 15), 100);
        $query = Project::query()->orderBy('name');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->boolean('active')) {
            $query->active();
        }

        $projects = $query->paginate($perPage);

        return ProjectResource::collection($projects);
    }

    /**
     * Crear proyecto (admin o encargado).
     */
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['budget'] = $data['budget'] ?? 0;
        $data['status'] = $data['status'] ?? 'activo';
        $project = Project::create($data);

        return (new ProjectResource($project))->response()->setStatusCode(201);
    }

    /**
     * Ver un proyecto por id.
     */
    public function show(int $id): ProjectResource
    {
        $project = Project::findOrFail($id);
        return new ProjectResource($project->fresh());
    }

    /**
     * Actualizar proyecto (admin o encargado).
     */
    public function update(UpdateProjectRequest $request, int $id): ProjectResource
    {
        $project = Project::findOrFail($id);
        $project->update($request->validated());

        return new ProjectResource($project->fresh());
    }

    /**
     * Eliminar proyecto (solo admin).
     */
    public function destroy(int $id): JsonResponse
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return response()->json(null, 204);
    }
}
