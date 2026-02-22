<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notice;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class NoticeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notices = Notice::orderBy('notice_date', 'desc')->paginate(10);
        return view('admin.notices.index', compact('notices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.notices.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'notice_date' => 'required|date',
            'status' => 'required|in:active,inactive',
        ]);

        $notice = new Notice();
        $notice->title = $request->title;
        $notice->slug = Str::slug($request->title);
        $notice->description = $request->description;
        $notice->notice_date = $request->notice_date;
        $notice->status = $request->status;

        if ($request->hasFile('attachment')) {
            $fileName = time() . '.' . $request->attachment->extension();
            $request->attachment->move(public_path('assets/attachments'), $fileName);
            $notice->attachment = $fileName;
        }

        $notice->save();

        return redirect()->route('admin.notices.index')->with('success', 'Notice created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Notice $notice)
    {
        return view('admin.notices.show', compact('notice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Notice $notice)
    {
        return view('admin.notices.edit', compact('notice'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Notice $notice)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'notice_date' => 'required|date',
            'status' => 'required|in:active,inactive',
        ]);

        $notice->title = $request->title;
        $notice->slug = Str::slug($request->title);
        $notice->description = $request->description;
        $notice->notice_date = $request->notice_date;
        $notice->status = $request->status;

        if ($request->hasFile('attachment')) {
            if ($notice->attachment && File::exists(public_path('assets/attachments/' . $notice->attachment))) {
                File::delete(public_path('assets/attachments/' . $notice->attachment));
            }
            
            $fileName = time() . '.' . $request->attachment->extension();
            $request->attachment->move(public_path('assets/attachments'), $fileName);
            $notice->attachment = $fileName;
        }

        $notice->save();

        return redirect()->route('admin.notices.index')->with('success', 'Notice updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notice $notice)
    {
        if ($notice->attachment && File::exists(public_path('assets/attachments/' . $notice->attachment))) {
            File::delete(public_path('assets/attachments/' . $notice->attachment));
        }
        
        $notice->delete();
        
        return redirect()->route('admin.notices.index')->with('success', 'Notice deleted successfully');
    }
}
