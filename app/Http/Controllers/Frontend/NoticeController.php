<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Support\Facades\Cache;

class NoticeController extends Controller
{
    public function index()
    {
        // Cache notices list for 15 minutes
        $notices = Cache::remember('notices_index_page_' . request()->get('page', 1), 15, function () {
            return Notice::active()->latest()->paginate(10);
        });
        
        return view('frontend.notices.index', compact('notices'));
    }
    
    public function show($slug)
    {
        // Cache individual notice for 30 minutes
        $notice = Cache::remember('notice_show_' . $slug, 30, function () use ($slug) {
            return Notice::where('slug', $slug)->firstOrFail();
        });
        
        return view('frontend.notices.show', compact('notice'));
    }
}
