<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PageContent;
use Illuminate\Support\Facades\File;

class PageContentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = PageContent::orderBy('page_name', 'asc')->orderBy('section', 'asc')->paginate(20);
        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'page_name' => 'required|string|max:100',
            'section' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'content' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $page = new PageContent();
        $page->page_name = $request->page_name;
        $page->section = $request->section;
        $page->title = $request->title;
        $page->content = $request->content;
        $page->status = $request->status;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/images/pages'), $imageName);
            $page->image = $imageName;
        }

        $page->save();

        return redirect()->route('admin.pages.index')->with('success', 'Page content created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(PageContent $page)
    {
        return view('admin.pages.show', compact('page'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PageContent $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PageContent $page)
    {
        $request->validate([
            'page_name' => 'required|string|max:100',
            'section' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'content' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $page->page_name = $request->page_name;
        $page->section = $request->section;
        $page->title = $request->title;
        $page->content = $request->content;
        $page->status = $request->status;

        if ($request->hasFile('image')) {
            if ($page->image && File::exists(public_path('assets/images/pages/' . $page->image))) {
                File::delete(public_path('assets/images/pages/' . $page->image));
            }
            
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/images/pages'), $imageName);
            $page->image = $imageName;
        }

        $page->save();

        return redirect()->route('admin.pages.index')->with('success', 'Page content updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PageContent $page)
    {
        if ($page->image && File::exists(public_path('assets/images/pages/' . $page->image))) {
            File::delete(public_path('assets/images/pages/' . $page->image));
        }
        
        $page->delete();
        
        return redirect()->route('admin.pages.index')->with('success', 'Page content deleted successfully');
    }
}
