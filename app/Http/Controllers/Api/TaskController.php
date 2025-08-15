<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{
    public function storeTask(Request $request)
    {
        $data = $request->validate([
            'project_id'   => ['required', 'integer', 'exists:projects,id'],
            'title'        => ['required', 'string'],
            'description'  => ['nullable', 'string'],
            'state_id'     => ['nullable', 'integer', 'exists:task_states,id'],
            'user_id'    => ['nullable', 'array'],
            'user_id.*'  => ['integer', 'exists:users,id'],
        ], [
            'project_id.required' => 'El proyecto es obligatorio.',
            'project_id.exists'   => 'El proyecto no existe.',
            'title.required'      => 'El título es obligatorio.',
        ]);

        return DB::transaction(function () use ($data) {
            if (empty($data['state_id'])) {
                $data['state_id'] = DB::table('task_states')->where('name', 'Creado')->value('id');
                if (!$data['state_id']) {
                    throw ValidationException::withMessages([
                        'state_id' => ['No existe el estado por defecto "Creado".'],
                    ]);
                }
            }

            $task = Task::create([
                'project_id'  => $data['project_id'],
                'title'       => $data['title'],
                'description' => $data['description'] ?? null,
                'state_id'    => $data['state_id'],
            ]);

            $assignees = collect($data['user_id'] ?? [])->unique()->values();
            if ($assignees->isNotEmpty()) {

                $task->assignees()->syncWithoutDetaching($assignees->all());
            }

            return response()->json([
                'success' => true,
                'message' => 'Tarea creada correctamente',
                'data'    => [
                    'task'      => $task,
                    'user_id' => $assignees->all(),
                ],
            ], 201);
        });
    }

    public function getTask(Request $request)
    {
        $data = $request->validate([
            'state_id'   => ['nullable', 'integer', 'exists:task_states,id'],
        ]);

        $tasks = Task::with(['state:id,name', 'assignees:id,name'])
            ->when(isset($data['state_id']), fn($q) => $q->where('state_id', $data['state_id']))
            ->get()
            ->map(function ($t) {
                return [
                    'id'        => $t->id,
                    'title'     => $t->title,
                    'state'     => optional($t->state)->name,
                    'assignees' => $t->assignees->pluck('name')->values(),
                ];
            });

        return response()->json([
            'success' => true,
            'data'    => $tasks
        ]);
    }
}
