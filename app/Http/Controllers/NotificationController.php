<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Update the user's notification preferences.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate the incoming request
        $validated = $request->validate([
            'task_reminders' => 'boolean',
            'team_updates' => 'boolean',
            'system_notifications' => 'boolean',
        ]);

        // Update the user's notification preferences
        $user->notification_preferences()->update([
            'task_reminders' => $validated['task_reminders'],
            'team_updates' => $validated['team_updates'],
            'system_notifications' => $validated['system_notifications'],
        ]);

        return back()->with('status', 'Notification preferences updated successfully!');
    }
}
