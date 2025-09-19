<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompletedController extends Controller
{
    public function showCompleted() //ito yun class
    {
        $user = Auth::user();
        return view('completed', compact('user'));
    }
}
