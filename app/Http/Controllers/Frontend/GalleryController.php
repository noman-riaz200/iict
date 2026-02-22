<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Support\Facades\Cache;

class GalleryController extends Controller
{
    public function index()
    {
        // Cache gallery for 30 minutes
        $gallery = Cache::remember('gallery_index', 30, function () {
            return Gallery::active()->latest()->get();
        });
        
        // Cache categories for 60 minutes
        $categories = Cache::remember('gallery_categories', 60, function () {
            return Gallery::active()->distinct()->pluck('category')->filter();
        });
        
        return view('frontend.gallery', compact('gallery', 'categories'));
    }
}
