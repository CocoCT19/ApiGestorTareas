<?php

namespace App\Http\Controllers\Api;

use App\Models\Project;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TaskController extends \App\Http\Controllers\Controller
{
    public function index(Request $request, Project $project)
    {
        if ($project->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permiso para ver las tareas de este proyecto',
            ], 403);
        }

        $tasks = $project->tasks()->get();

        return response()->json([
            'data' => $tasks,
        ]);
    }

    public function store(StoreTaskRequest $request, Project $project)
    {
        if ($project->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permiso para agregar tareas a este proyecto',
            ], 403);
        }

        $task = $project->tasks()->create($request->validated());

        return response()->json([
            'message' => 'Tarea creada exitosamente',
            'data' => $task->refresh()->toArray(),
        ], 201);
    }

    public function show(Request $request, Project $project, Task $task)
    {
        if ($project->user_id !== $request->user()->id || $task->project_id !== $project->id) {
            return response()->json([
                'message' => 'No tienes permiso para ver esta tarea',
            ], 403);
        }

        return response()->json([
            'data' => $task,
        ]);
    }

    public function update(UpdateTaskRequest $request, Project $project, Task $task)
    {
        if ($project->user_id !== $request->user()->id || $task->project_id !== $project->id) {
            return response()->json([
                'message' => 'No tienes permiso para actualizar esta tarea',
            ], 403);
        }

        $task->update($request->validated());

        return response()->json([
            'message' => 'Tarea actualizada exitosamente',
            'data' => $task,
        ]);
    }

    public function toggleComplete(Request $request, Project $project, Task $task)
    {
        if ($project->user_id !== $request->user()->id || $task->project_id !== $project->id) {
            return response()->json([
                'message' => 'No tienes permiso para modificar esta tarea',
            ], 403);
        }

        $task->toggleComplete();

        return response()->json([
            'message' => 'Estado de la tarea actualizado',
            'data' => $task,
        ]);
    }

    public function destroy(Request $request, Project $project, Task $task)
    {
        if ($project->user_id !== $request->user()->id || $task->project_id !== $project->id) {
            return response()->json([
                'message' => 'No tienes permiso para eliminar esta tarea',
            ], 403);
        }

        $task->delete();

        return response()->json([
            'message' => 'Tarea eliminada exitosamente',
        ]);
    }
}
