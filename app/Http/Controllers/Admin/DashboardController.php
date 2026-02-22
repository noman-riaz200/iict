<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Notice;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\Gallery;
use App\Models\Program;
use App\Models\Application;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        $stats = [
            'totalNews' => News::count(),
            'totalNotices' => Notice::count(),
            'totalEvents' => Event::count(),
            'totalFaculty' => Faculty::count(),
            'totalGallery' => Gallery::count(),
            'totalPrograms' => Program::count(),
            'totalApplications' => Application::count(),
            'pendingApplications' => Application::where('status', 'pending')->count(),
            'recentApplications' => Application::orderBy('created_at', 'desc')->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
