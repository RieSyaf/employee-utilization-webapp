<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Task;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index')->with('tasks', $tasks);
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'task_id' => 'required|unique:tasks,task_id',
            'category' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->route('tasks.create')
                ->withErrors($validator)
                ->withInput();
        }

        $task = new Task();
        $task->task_id = $request->task_id;
        $task->category = $request->category;

        if ($task->save()) {
            return redirect('tasks')->with('flash_message', 'Task Added!');
        } else {
            return redirect()->route('tasks.create')->with('flash_message', 'Fail, Try Again');
        }
    }

    public function edit(string $id): View
    {
        $task = Task::find($id);
        return view('tasks.edit')->with('task', $task);
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $task = Task::find($id);

        $request->validate([
            'task_id' => 'required|string|max:255|unique:tasks,task_id,' . $id,
            'category' => 'required|string|max:255',
        ]);

        $task->task_id = $request->task_id;
        $task->category = $request->category;
        $task->save();

        return redirect()->route('tasks.index')->with('flash_message', 'Task updated successfully!');
    }

    public function destroy(string $id): RedirectResponse
    {
        Task::destroy($id);
        return redirect('tasks')->with('flash_message', 'Task deleted!');
    }
}
