<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::all();

        return response()->json([
            'message' => 'Todos retrieved successfully',
            'data' => $todos
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'in:low,medium,high'
        ]);

        $todo = Todo::create($validated);

        return response()->json([
            'message' => 'Todo created',
            'data' => $todo
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $todo = Todo::find($id);

        if(!$todo){
            return response()->json([
                'message' => 'Todo not found'
            ],404);
        }

        return response()->json([
            'message' => 'Todo retrieved',
            'data' => $todo
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $todo = Todo::find($id);

        if(!$todo){
            return response()->json([
                'message' => 'Todo not found'
            ],404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'in:low,medium,high',
            'completed' => 'boolean'
        ]);

        $todo->update($validated);

        return response()->json([
            'message' => 'Todo updated',
            'data' => $todo
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todo = Todo::find($id);

        if(!$todo){
            return response()->json([
                'message' => 'Todo not found'
            ],404);
        }

        $todo->delete();

        return response()->json([
            'message' => 'Todo deleted'
        ],204);
    }

    public function complete($id)
    {
        $todo = Todo::find($id);

        if(!$todo){
            return response()->json([
                'message' => 'Todo not found'
            ],404);
        }

        $todo->completed = true;
        $todo->save();

        return response()->json([
            'message' => 'Todo completed',
            'data' => $todo
        ],200);
    }
}
