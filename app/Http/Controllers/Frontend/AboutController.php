<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use App\Models\Faculty;
use Illuminate\Support\Facades\Cache;

class AboutController extends Controller
{
    public function index()
    {
        $aboutContent = Cache::remember('about_page_content', 60, function () {
            return PageContent::forPage('about')->active()->get();
        });
        
        return view('frontend.about', compact('aboutContent'));
    }
    
    public function missionVision()
    {
        $content = Cache::remember('mission_vision_content', 60, function () {
            return PageContent::forPage('mission-vision')->active()->get();
        });
        
        return view('frontend.about.mission-vision', compact('content'));
    }
    
    public function history()
    {
        $content = Cache::remember('history_content', 60, function () {
            return PageContent::forPage('history')->active()->get();
        });
        
        return view('frontend.about.history', compact('content'));
    }
    
    public function infrastructure()
    {
        $content = Cache::remember('infrastructure_content', 60, function () {
            return PageContent::forPage('infrastructure')->active()->get();
        });
        
        return view('frontend.about.infrastructure', compact('content'));
    }
    
    public function undergraduate()
    {
        $content = Cache::remember('undergraduate_content', 60, function () {
            return PageContent::forPage('undergraduate')->active()->get();
        });
        
        return view('frontend.academic.undergraduate', compact('content'));
    }
    
    public function graduate()
    {
        $content = Cache::remember('graduate_content', 60, function () {
            return PageContent::forPage('graduate')->active()->get();
        });
        
        return view('frontend.academic.graduate', compact('content'));
    }
    
    public function phd()
    {
        $content = Cache::remember('phd_content', 60, function () {
            return PageContent::forPage('phd')->active()->get();
        });
        
        return view('frontend.academic.phd', compact('content'));
    }
    
    public function research()
    {
        $content = Cache::remember('research_content', 60, function () {
            return PageContent::forPage('research')->active()->get();
        });
        
        return view('frontend.research', compact('content'));
    }
    
    public function director()
    {
        $content = Cache::remember('director_content', 60, function () {
            return PageContent::forPage('director')->active()->get();
        });
        
        return view('frontend.people.director', compact('content'));
    }
    
    public function facultyMembers()
    {
        $faculty = Cache::remember('all_faculty', 60, function () {
            return Faculty::active()->ordered()->get();
        });
        
        return view('frontend.people.faculty', compact('faculty'));
    }
    
    public function staff()
    {
        $content = Cache::remember('staff_content', 60, function () {
            return PageContent::forPage('staff')->active()->get();
        });
        
        return view('frontend.people.staff', compact('content'));
    }
    
    public function library()
    {
        $content = Cache::remember('library_content', 60, function () {
            return PageContent::forPage('library')->active()->get();
        });
        
        return view('frontend.facilities.library', compact('content'));
    }
    
    public function computerLab()
    {
        $content = Cache::remember('computer_lab_content', 60, function () {
            return PageContent::forPage('computer-lab')->active()->get();
        });
        
        return view('frontend.facilities.computer-lab', compact('content'));
    }
    
    public function hostel()
    {
        $content = Cache::remember('hostel_content', 60, function () {
            return PageContent::forPage('hostel')->active()->get();
        });
        
        return view('frontend.facilities.hostel', compact('content'));
    }
    
    public function career()
    {
        $content = Cache::remember('career_content', 60, function () {
            return PageContent::forPage('career')->active()->get();
        });
        
        return view('frontend.career', compact('content'));
    }
}
