<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faculty;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class FacultyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faculty = Faculty::orderBy('position', 'asc')->paginate(10);
        return view('admin.faculty.index', compact('faculty'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.faculty.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:50',
            'biography' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'research_interests' => 'nullable',
            'position' => 'required|integer',
            'status' => 'required|in:active,inactive',
        ]);

        $faculty = new Faculty();
        $faculty->name = $request->name;
        $faculty->slug = Str::slug($request->name);
        $faculty->designation = $request->designation;
        $faculty->department = $request->department;
        $faculty->email = $request->email;
        $faculty->phone = $request->phone;
        $faculty->biography = $request->biography;
        $faculty->research_interests = $request->research_interests;
        $faculty->position = $request->position;
        $faculty->status = $request->status;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/images/faculty'), $imageName);
            $faculty->image = $imageName;
        }

        $faculty->save();

        return redirect()->route('admin.faculty.index')->with('success', 'Faculty member created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Faculty $faculty)
    {
        return view('admin.faculty.show', compact('faculty'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Faculty $faculty)
    {
        return view('admin.faculty.edit', compact('faculty'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Faculty $faculty)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:50',
            'biography' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'research_interests' => 'nullable',
            'position' => 'required|integer',
            'status' => 'required|in:active,inactive',
        ]);

        $faculty->name = $request->name;
        $faculty->slug = Str::slug($request->name);
        $faculty->designation = $request->designation;
        $faculty->department = $request->department;
        $faculty->email = $request->email;
        $faculty->phone = $request->phone;
        $faculty->biography = $request->biography;
        $faculty->research_interests = $request->research_interests;
        $faculty->position = $request->position;
        $faculty->status = $request->status;

        if ($request->hasFile('image')) {
            if ($faculty->image && File::exists(public_path('assets/images/faculty/' . $faculty->image))) {
                File::delete(public_path('assets/images/faculty/' . $faculty->image));
            }
            
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/images/faculty'), $imageName);
            $faculty->image = $imageName;
        }

        $faculty->save();

        return redirect()->route('admin.faculty.index')->with('success', 'Faculty member updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faculty $faculty)
    {
        if ($faculty->image && File::exists(public_path('assets/images/faculty/' . $faculty->image))) {
            File::delete(public_path('assets/images/faculty/' . $faculty->image));
        }
        
        $faculty->delete();
        
        return redirect()->route('admin.faculty.index')->with('success', 'Faculty member deleted successfully');
    }
}
