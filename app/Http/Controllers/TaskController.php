<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Liste uniquement les taches de l'utilisateur connecte
    public function index()
    {
        $tasks = auth()->user()->tasks()->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    // Assigner automatiquement l'user connecte
    public function store(Request $request)
    {
        $request->validate([
            'title' =>'required|min:3|max:255',
            'description' =>'nullable|max:1000',
        ]);

        auth()->user()->tasks()->create($request->only(['title', 'description']));

        return redirect()->route('tasks.index')
            ->with('success', 'Tache creee !');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate(['title' =>'required|min:3|max:255']);
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'completed' => $request->has('completed'),
        ]);
        return redirect()->route('tasks.index')->with('success', 'Tache modifiee !');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tache supprimee !');
    }}
