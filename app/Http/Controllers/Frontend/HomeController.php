<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Notice;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\Gallery;
use App\Models\Slider;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Cache duration in minutes (30 minutes for production)
        $cacheDuration = 30;
        
        // Sliders - cached
        $sliders = Cache::remember('home_sliders', $cacheDuration, function () {
            return Slider::active()->ordered()->get();
        });
        
        // Notices - cached
        $notices = Cache::remember('home_notices', $cacheDuration, function () {
            return Notice::active()->latest()->limit(5)->get();
        });
        
        // Events - cached
        $events = Cache::remember('home_events', $cacheDuration, function () {
            return Event::active()->upcoming()->limit(3)->get();
        });
        
        // Faculty - cached with select to limit columns
        $faculty = Cache::remember('home_faculty', $cacheDuration, function () {
            return Faculty::active()
                ->ordered()
                ->limit(4)
                ->get(['id', 'name', 'slug', 'designation', 'email', 'image']);
        });
        
        // Gallery - cached
        $gallery = Cache::remember('home_gallery', $cacheDuration, function () {
            return Gallery::active()
                ->latest()
                ->limit(4)
                ->get(['id', 'title', 'image']);
        });
        
        // News - cached
        $news = Cache::remember('home_news', $cacheDuration, function () {
            return News::active()
                ->featured()
                ->latest()
                ->limit(3)
                ->get();
        });
        
        return view('frontend.home', compact('sliders', 'notices', 'events', 'faculty', 'gallery', 'news'));
    }
}
