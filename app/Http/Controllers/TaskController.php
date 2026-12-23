<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Task;
use App\Models\User;
use App\TaskStatus;
class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = auth()->user()->tasks()->get();
        // $data = Task::all();
        $trash = Task::onlyTrashed()->get();
        return view('task.index', compact('data', 'trash'));
    }
 

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('task.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:3',
            'description' => 'required|min:5'
        ]);
        $validated['user_id'] = auth()->id();
        $task = Task::create($validated);
        return redirect()->route('task.index')->with('success', 'Task created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = auth()->user()->tasks()->find($id);
        if(!$task){
            abort(403);
        } 
        return view('task.update', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task = auth()->user()->tasks()->find($id);
        if(!$task){
            abort(403);
        } 
        $updated = $request->validate([
            'title' => 'required|min:3',
            'description' => 'required',
            'status' => ['required', Rule::enum(TaskStatus::class)],
        ]);
        $task->update($updated);
        return redirect()->route('task.index')->with('success', 'Task updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = auth()->user()->tasks()->find($id);

        if (!$task) {
            abort(403);
        }
       $task->delete();
        return redirect()->route('task.index')->with('success', 'Task deleted!');
    }

    public function restore(String $id){
        $task = auth()->user()->tasks()->onlyTrashed()->findOrFail($id);

        if(!$task){
            abort(403);
        }
        $task->restore();
        return redirect()->route('task.index')->with('success', 'Task restored');
    }

}
