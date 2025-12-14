<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Show all tasks
     */
    public function index()
    {
        $tasks = DB::table('tasks')->get();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Test method (returns raw tasks data)
     */
    public function test()
    {
        return DB::table('tasks')->get();
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store new task
     */
    public function store(StoreTaskRequest $request)
    {
        $validatedData = $request->validated();

        $imagePath = null;
        if ($request->hasFile('img')) {
            $imagePath = $request->file('img')->store('tasks', 'public');
        }

        DB::table('tasks')->insert([
            'title'       => $validatedData['title'],
            'description' => $validatedData['desc'],
            'image'       => $imagePath,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    /**
     * Show edit form
     */
    public function editPage($id)
    {
        $task = DB::table('tasks')->where('id', $id)->first();
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update existing task
     */
    public function update(UpdateTaskRequest $request, $id)
    {
        $validatedData = $request->validated();

        $imagePath = null;
        if ($request->hasFile('img')) {
            $imagePath = $request->file('img')->store('tasks', 'public');
        }

        DB::table('tasks')->where('id', $id)->update([
            'title'       => $validatedData['title'],
            'description' => $validatedData['desc'],
            'image'       => $imagePath ?? DB::table('tasks')->where('id', $id)->value('image'),
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Delete task
     */
    public function destroy($id)
    {
        DB::table('tasks')->where('id', $id)->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
