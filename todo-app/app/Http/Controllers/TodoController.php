<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\Todo;


class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::simplePaginate(3);
        return view("todos.index", compact("todos"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("todos.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'string|max:255|required',
            'description'=> 'nullable|string',
            'completed'=> 'boolean',
        ]);
        Todo::create([
            'title'=> $validated['title'],
            'description'=> $validated['description'] ?? null,
            'completed'=> $validated['completed'] ?? false,
        ]);
        
        return redirect()->route('todos.index')->with('success','Todo created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        return view('todos.show', compact('todo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'required|boolean'
        ]);

        $todo->update($validated);

        return redirect()->route('todos.index')
            ->with('success', 'Todo updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->route('todo.index')->with('success','Todo deleted');
    }
}
