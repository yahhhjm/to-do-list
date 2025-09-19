<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemplatesController extends Controller
{
    public function showTemplates() //ito yun class
    {
        $user = Auth::user();
        return view('templates', compact('user'));
    }
}
