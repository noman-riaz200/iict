<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gallery = Gallery::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.gallery.index', compact('gallery'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.gallery.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable',
            'status' => 'required|in:active,inactive',
        ]);

        $gallery = new Gallery();
        $gallery->title = $request->title;
        $gallery->category = $request->category;
        $gallery->description = $request->description;
        $gallery->status = $request->status;

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/images/gallery'), $imageName);
            $gallery->image = $imageName;
        }

        $gallery->save();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery)
    {
        return view('admin.gallery.show', compact('gallery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable',
            'status' => 'required|in:active,inactive',
        ]);

        $gallery->title = $request->title;
        $gallery->category = $request->category;
        $gallery->description = $request->description;
        $gallery->status = $request->status;

        if ($request->hasFile('image')) {
            if ($gallery->image && File::exists(public_path('assets/images/gallery/' . $gallery->image))) {
                File::delete(public_path('assets/images/gallery/' . $gallery->image));
            }
            
            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/images/gallery'), $imageName);
            $gallery->image = $imageName;
        }

        $gallery->save();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $gallery)
    {
        if ($gallery->image && File::exists(public_path('assets/images/gallery/' . $gallery->image))) {
            File::delete(public_path('assets/images/gallery/' . $gallery->image));
        }
        
        $gallery->delete();
        
        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image deleted successfully');
    }
}
