<?php

namespace App\Http\Controllers\Api;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Http\Request;


class ProjectController extends \App\Http\Controllers\Controller
{
    /**
     * Display a listing of the user's projects.
     */
    public function index(Request $request)
    {
        $projects = $request->user()->projects()->get();

        return response()->json([
            'data' => $projects,
        ]);
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $project = $request->user()->projects()->create($request->validated());

        return response()->json([
            'message' => 'Proyecto creado exitosamente',
            'data' => $project,
        ], 201);
    }

    /**
     * Display the specified project.
     */
    public function show(Request $request, Project $project)
    {
        if ($project->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permiso para ver este proyecto',
            ], 403);
        }

        return response()->json([
            'data' => $project,
        ]);
    }

    /**
     * Update the specified project in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        if ($project->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permiso para actualizar este proyecto',
            ], 403);
        }

        $project->update($request->validated());

        return response()->json([
            'message' => 'Proyecto actualizado exitosamente',
            'data' => $project,
        ]);
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Request $request, Project $project)
    {
        if ($project->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permiso para eliminar este proyecto',
            ], 403);
        }

        $project->delete();

        return response()->json([
            'message' => 'Proyecto eliminado exitosamente',
        ]);
    }
}
