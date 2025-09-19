<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodayController extends Controller

{

        public function showToday()
        {
            // Fetch all users from the database
            $user = Auth::user(); // You can adjust this query depending on the data you need (e.g., pagination or conditions)

            // Pass the users to the view
            return view('today', compact('user'));
        }

}
