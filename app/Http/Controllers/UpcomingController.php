<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpcomingController extends Controller
{



        public function showUpcoming()
        {
            // Fetch all users from the database
            $user = Auth::user(); // You can adjust this query depending on the data you need (e.g., pagination or conditions)

            // Pass the users to the view
            return view('upcoming', compact('user'));
        }


}
