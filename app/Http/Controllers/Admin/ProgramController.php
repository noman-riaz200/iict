<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Program;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $programs = Program::orderBy('type', 'asc')->orderBy('name', 'asc')->paginate(10);
        return view('admin.programs.index', compact('programs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.programs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:undergraduate,graduate,phd',
            'duration' => 'required|string|max:50',
            'description' => 'required',
            'eligibility' => 'required',
            'fees' => 'required|numeric',
            'application_deadline' => 'required|date',
            'seats' => 'required|integer',
            'status' => 'required|in:open,closed,coming_soon',
            'is_active' => 'nullable|boolean',
        ]);

        $program = new Program();
        $program->name = $request->name;
        $program->slug = Str::slug($request->name);
        $program->type = $request->type;
        $program->duration = $request->duration;
        $program->description = $request->description;
        $program->eligibility = $request->eligibility;
        $program->fees = $request->fees;
        $program->application_deadline = $request->application_deadline;
        $program->seats = $request->seats;
        $program->status = $request->status;
        $program->is_active = $request->is_active ? true : false;

        $program->save();

        return redirect()->route('admin.programs.index')->with('success', 'Program created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Program $program)
    {
        return view('admin.programs.show', compact('program'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Program $program)
    {
        return view('admin.programs.edit', compact('program'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Program $program)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:undergraduate,graduate,phd',
            'duration' => 'required|string|max:50',
            'description' => 'required',
            'eligibility' => 'required',
            'fees' => 'required|numeric',
            'application_deadline' => 'required|date',
            'seats' => 'required|integer',
            'status' => 'required|in:open,closed,coming_soon',
            'is_active' => 'nullable|boolean',
        ]);

        $program->name = $request->name;
        $program->slug = Str::slug($request->name);
        $program->type = $request->type;
        $program->duration = $request->duration;
        $program->description = $request->description;
        $program->eligibility = $request->eligibility;
        $program->fees = $request->fees;
        $program->application_deadline = $request->application_deadline;
        $program->seats = $request->seats;
        $program->status = $request->status;
        $program->is_active = $request->is_active ? true : false;

        $program->save();

        return redirect()->route('admin.programs.index')->with('success', 'Program updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Program $program)
    {
        $program->delete();
        
        return redirect()->route('admin.programs.index')->with('success', 'Program deleted successfully');
    }
}
