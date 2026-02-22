<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Facades\Cache;

class EventController extends Controller
{
    public function index()
    {
        // Cache events list for 15 minutes
        $events = Cache::remember('events_index_page_' . request()->get('page', 1), 15, function () {
            return Event::active()->latest()->paginate(10);
        });
        
        return view('frontend.events.index', compact('events'));
    }
    
    public function show($slug)
    {
        // Cache individual event for 30 minutes
        $event = Cache::remember('event_show_' . $slug, 30, function () use ($slug) {
            return Event::where('slug', $slug)->firstOrFail();
        });
        
        return view('frontend.events.show', compact('event'));
    }
}
