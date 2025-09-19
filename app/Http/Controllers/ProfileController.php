<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;


class ProfileController extends Controller
{

    // public function showProfile() //ito yun class
    // {

    //     // Fetch all users from the database
    //     $user = Auth::user(); // You can adjust this query depending on the data you need (e.g., pagination or conditions)
    //     // Pass the users to the view
    //     return view('edit_users', compact('user'));
    // }
    // public function update(Request $request)
    // {
    //     // Validate input data
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|max:255',
    //         'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    //     ]);

    //     // Get the current logged-in user
    //     $user = Auth::user();

    //     // Update the user's name and email
    //     $user->name = $validated['name'];
    //     $user->email = $validated['email'];

    //     // Check if a new profile picture is uploaded
    //     if ($request->hasFile('profile_picture')) {
    //         // Delete the old profile picture if it exists
    //         if ($user->profile_picture && Storage::exists('public/' . $user->profile_picture)) {
    //             Storage::delete('public/' . $user->profile_picture);
    //         }

    //         // Store the new profile picture
    //         $path = $request->file('profile_picture')->store('profile_pictures', 'public');
    //         $user->profile_picture = $path;
    //     }

    //     // Save the updated user data
    //     $user->save();

    //     // Redirect back to the profile page with a success message
    //     return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    // }
    public function edit(Request $request)
{
    return view('edit_user', [
        'user' => $request->user(),
    ]);
}

// public function update(Request $request)
// {
//     $validated = $request->validate([
//         'name' => ['required', 'string', 'max:255'],
//         'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $request->user()->user_id],
//         // 'bio' => ['nullable', 'string', 'max:500'],
//         // 'twitter_url' => ['nullable', 'url'],
//         // 'github_url' => ['nullable', 'url'],
//         // 'linkedin_url' => ['nullable', 'url'],
//     ]);

//     $user = $request->user();
//     $user->fill($validated);

//     if ($request->hasFile('profile_picture')) {
//         $user->profile_picture = $request->file('profile_picture')->store('profile-pictures', 'public');
//     }

//     $user->save();

//     return redirect()->route('profile.edit')->with('status', 'profile-updated');
// }


public function update(Request $request)
{
    $userId = auth()->user()->user_id; // Get the logged-in user's ID

    // Validate the request
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $userId . ',user_id', // Ensure email is unique except for the current user
        'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Validate image upload
    ]);

    // Check if email is already taken by another user
    $existingUser = User::where('email', $request->email)
                        ->where('user_id', '<>', $userId) // Exclude current user
                        ->count();

    if ($existingUser > 0) {
        return redirect()->back()->withErrors(['email' => 'This email is already taken.']);
    }

    // Update user profile
    $user = User::findOrFail($userId);
    $user->name = $request->name;
    $user->email = $request->email;

  // Handle profile picture upload dynamically
if ($request->hasFile('profile_picture')) {
    $file = $request->file('profile_picture');

    // Generate a unique filename with timestamp
    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

    // Store the file in the "profile_pictures" directory in the "public" disk
    $path = $file->storeAs('profile_pictures', $filename, 'public');

    // Delete old profile picture if it exists and is not the default
    if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
        Storage::disk('public')->delete($user->profile_picture);
    }

    // Save new profile picture path in the database
    $user->profile_picture = $path;
}

    $user->save();

    return redirect()->back()->with('success', 'Profile updated successfully.');
}

}



