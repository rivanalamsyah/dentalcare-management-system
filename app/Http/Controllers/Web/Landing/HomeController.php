<?php

namespace App\Http\Controllers\Web\Landing;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->take(6)->get();
        $doctors = \App\Models\Doctor::with('user')->where('is_active', true)->take(4)->get();
        return view('welcome', compact('services', 'doctors'));
    }
}
