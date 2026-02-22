<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::orderBy('position', 'asc')->paginate(10);
        return view('admin.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url',
            'button_text' => 'nullable|string|max:50',
            'position' => 'required|integer',
            'status' => 'required|in:active,inactive',
        ]);

        $slider = new Slider();
        $slider->title = $request->title;
        $slider->subtitle = $request->subtitle;
        $slider->link = $request->link;
        $slider->button_text = $request->button_text;
        $slider->position = $request->position;
        $slider->status = $request->status;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/images/sliders'), $imageName);
            $slider->image = $imageName;
        }

        $slider->save();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Slider $slider)
    {
        return view('admin.sliders.show', compact('slider'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url',
            'button_text' => 'nullable|string|max:50',
            'position' => 'required|integer',
            'status' => 'required|in:active,inactive',
        ]);

        $slider->title = $request->title;
        $slider->subtitle = $request->subtitle;
        $slider->link = $request->link;
        $slider->button_text = $request->button_text;
        $slider->position = $request->position;
        $slider->status = $request->status;

        if ($request->hasFile('image')) {
            if ($slider->image && File::exists(public_path('assets/images/sliders/' . $slider->image))) {
                File::delete(public_path('assets/images/sliders/' . $slider->image));
            }
            
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/images/sliders'), $imageName);
            $slider->image = $imageName;
        }

        $slider->save();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider)
    {
        if ($slider->image && File::exists(public_path('assets/images/sliders/' . $slider->image))) {
            File::delete(public_path('assets/images/sliders/' . $slider->image));
        }
        
        $slider->delete();
        
        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted successfully');
    }
}
