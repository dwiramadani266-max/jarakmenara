<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class ActivityController extends Controller
{
    public function dashboard()
    {
        $latestActivities = Activity::latest()->take(5)->get(); // ambil 5 aktivitas terbaru
        return view('admin.dashboard', compact('latestActivities'));
    }
}
