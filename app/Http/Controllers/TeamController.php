<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    public function showTeam() //ito yun class
    {
        $user = Auth::user();
        return view('add_team', compact('user'));
    }
}
