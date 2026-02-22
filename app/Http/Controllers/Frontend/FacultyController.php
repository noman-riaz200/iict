<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Support\Facades\Cache;

class FacultyController extends Controller
{
    public function index()
    {
        // Cache faculty list for 30 minutes
        $faculty = Cache::remember('faculty_index', 30, function () {
            return Faculty::active()->ordered()->get(['id', 'name', 'slug', 'designation', 'email', 'image']);
        });
        
        return view('frontend.faculty.index', compact('faculty'));
    }
    
    public function show($slug)
    {
        // Cache individual faculty member for 30 minutes
        $member = Cache::remember('faculty_show_' . $slug, 30, function () use ($slug) {
            return Faculty::where('slug', $slug)->firstOrFail();
        });
        
        return view('frontend.faculty.show', compact('member'));
    }
}
