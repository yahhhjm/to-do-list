<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TaskModel;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function showDashboard()
        {
            // Fetch all users from the database
            $user = Auth::user(); // You can adjust this query depending on the data you need (e.g., pagination or conditions)


            $now = Carbon::now();

            // Define start and end of this week
            $startOfThisWeek = $now->startOfWeek();
            $endOfThisWeek = $now->copy()->endOfWeek();

            // Define start and end of last week
            $startOfLastWeek = Carbon::now()->subWeek()->startOfWeek();
            $endOfLastWeek = Carbon::now()->subWeek()->endOfWeek();

            // Count tasks
            $tasksThisWeek = TaskModel::whereBetween('created_at', [$startOfThisWeek, $endOfThisWeek])->count();
            $tasksLastWeek = TaskModel::whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])->count();

            // Avoid division by zero
            if ($tasksLastWeek == 0) {
                $percentageIncrease = $tasksThisWeek > 0 ? 100 : 0;
            } else {
                $percentageIncrease = (($tasksThisWeek - $tasksLastWeek) / $tasksLastWeek) * 100;
            }


             // ✅ Count completed tasks
                $completedThisWeek = TaskModel::where('status', 'completed')
                ->whereBetween('created_at', [$startOfThisWeek, $endOfThisWeek])
                ->count();

            $completedLastWeek = TaskModel::where('status', 'completed')
                ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
                ->count();

            if ($completedLastWeek == 0) {
                $completedIncrease = $completedThisWeek > 0 ? 100 : 0;
            } else {
                $completedIncrease = (($completedThisWeek - $completedLastWeek) / $completedLastWeek) * 100;
            }

                    // Round percentages
                    $percentageIncrease = round($percentageIncrease, 2);
                    $completedIncrease = round($completedIncrease, 2);
                    $totalTasks = TaskModel::count();
                    $totalCompleted = TaskModel::where('status', 'completed')->count();

                    if ($totalTasks === 0) {
                        $completionRate = 0;
                    } else {
                        $completionRate = ($totalCompleted / $totalTasks) * 100;
                    }

                    $completionRate = round($completionRate, 2); // Optional: round to 2 decimals



              // Total in-progress tasks this week
                    $inProgressThisWeek = TaskModel::where('status', 'in_progress')
                    ->whereBetween('created_at', [$startOfThisWeek, $endOfThisWeek])
                    ->count();

                    // In-progress last week
                    $inProgressLastWeek = TaskModel::where('status', 'in_progress')
                    ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
                    ->count();

                    // % change
                    if ($inProgressLastWeek == 0) {
                    $inProgressChange = $inProgressThisWeek > 0 ? 100 : 0;
                    } else {
                    $inProgressChange = (($inProgressThisWeek - $inProgressLastWeek) / $inProgressLastWeek) * 100;
                    }

                    $inProgressChange = round($inProgressChange, 2);


                    // Overdue = not completed and due_date in the past
                    $overdueThisWeek = TaskModel::where('status', '!=', 'completed')
                    ->where('due_date', '<', Carbon::now())
                    ->whereBetween('created_at', [$startOfThisWeek, $endOfThisWeek])
                    ->count();

                    $overdueLastWeek = TaskModel::where('status', '!=', 'completed')
                    ->where('due_date', '<', Carbon::now()->subWeek())
                    ->whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])
                    ->count();

                    if ($overdueLastWeek == 0) {
                    $overdueChange = $overdueThisWeek > 0 ? 100 : 0;
                    } else {
                    $overdueChange = (($overdueThisWeek - $overdueLastWeek) / $overdueLastWeek) * 100;
                    }

                    $overdueChange = round($overdueChange, 2);


            // Pass the users to the view
            return view('dashboard', compact(
                'user',
                'tasksThisWeek',
                'percentageIncrease',
                'completedThisWeek',
                'completedIncrease',
                'totalTasks',
                'totalCompleted',
                'completionRate',
                'inProgressThisWeek',
                'inProgressChange',
                'overdueThisWeek',
                'overdueChange'
            ));
        }

}
