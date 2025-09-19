<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FilterController extends Controller
{
    public function showFilter() //ito yun class
    {
        $user = Auth::user();
        return view('filters_labels', compact('user'));
    }
}
