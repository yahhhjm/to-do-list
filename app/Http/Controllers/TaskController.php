<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TaskModel;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Show the tasks and user details to the logged-in user.
     *
     * @return \Illuminate\View\View
     */
    public function showTask()
    {
        // Ensure the user is authenticated
        if (Auth::check()) {
            // Fetch tasks belonging to the logged-in user
            $tasks = TaskModel::where('user_id', Auth::id())->get();

            // Get the logged-in user
            $user = Auth::user();  // This will return the current logged-in user

            // Pass tasks and user data to the view
            return view('tasks/task', compact('tasks', 'user'));
        } else {
            // Redirect to login if no user is authenticated
            return redirect()->route('welcome');
        }
    }


    public function store(Request $request)
    {
        // Validate input data
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:pending,in_progress,completed',
            'project' => 'required|in:Home,Work,Shopping',
        ]);

        // Create task
        TaskModel::create([
            'user_id' => Auth::id(), // Get logged-in user ID
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'status' => $request->status,
            'project'=> $request->project,
        ]);

        return redirect()->route('task.show')->with('success', 'Task added successfully!');
    }
    public function update(Request $request, $id)
{
    $task = TaskModel::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'due_date' => 'nullable|date',
        'priority' => 'required|in:low,medium,high',
        'status' => 'required|in:pending,in_progress,completed',
    ]);

    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'due_date' => $request->due_date,
        'priority' => $request->priority,
        'status' => $request->status,
    ]);

    return redirect()->route('task.show')->with('success', 'Task updated successfully!');
}

public function toggleCompletion01(Request $request, $task_id)
{
    // Find the task by its task_id
    $task = TaskModel::findOrFail($task_id);

    // Get the status from the request
    $status = $request->input('status');

    // Update the task's status
    $task->update([
        'status' => $status,  // Update the status to either 'completed' or 'pending'
    ]);

    // Respond with success
    return response()->json(['success' => true]);
}






public function destroy($id)
{
    // TaskModel::findOrFail($task_id)->delete();
    TaskModel::where('task_id', $id)->firstOrFail()->delete();
    return redirect()->route('task.show')->with('success', 'Task deleted successfully!');
}

}

