<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()->latest()->get();

        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'completed' => ['sometimes', 'boolean'],
        ]);

        $task = $request->user()->tasks()->create($validated);

        return response()->json([
            'message' => 'Tarefa criada com sucesso.',
            'task' => $task,
        ], 201);
    }

    public function show(Request $request, Task $task)
    {
        if (!$this->userOwnsTask($request, $task)) {
            return $this->forbiddenResponse('Você não tem permissão para acessar esta tarefa.');
        }

        return response()->json($task);
    }

    public function update(Request $request, Task $task)
    {
        if (!$this->userOwnsTask($request, $task)) {
            return $this->forbiddenResponse('Você não tem permissão para atualizar esta tarefa.');
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'completed' => ['sometimes', 'boolean'],
        ]);

        $task->update($validated);

        return response()->json([
            'message' => 'Tarefa atualizada com sucesso.',
            'task' => $task,
        ]);
    }

    public function destroy(Request $request, Task $task)
    {
        if (!$this->userOwnsTask($request, $task)) {
            return $this->forbiddenResponse('Você não tem permissão para deletar esta tarefa.');
        }

        $task->delete();

        return response()->json([
            'message' => 'Tarefa deletada com sucesso.',
        ]);
    }

    private function userOwnsTask(Request $request, Task $task): bool
    {
        return $task->user_id === $request->user()->id;
    }

    private function forbiddenResponse(string $message)
    {
        return response()->json([
            'message' => $message,
        ], 403);
    }
}
