<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of the news.
     */
    public function index()
    {
        $news = News::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(9);
        
        $featuredNews = News::where('status', 'active')
            ->where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();
            
        return view('frontend.news.index', compact('news', 'featuredNews'));
    }

    /**
     * Display the specified news.
     */
    public function show($slug)
    {
        $news = News::where('slug', $slug)->firstOrFail();
        
        // Get related news (same category or recent)
        $relatedNews = News::where('status', 'active')
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(3)
            ->get();
            
        return view('frontend.news.show', compact('news', 'relatedNews'));
    }
}
