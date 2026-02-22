<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdmissionController extends Controller
{
    public function index()
    {
        $openPrograms = Program::active()->open()->get();
        return view('frontend.admission.index', compact('openPrograms'));
    }
    
    public function programs()
    {
        $programs = Program::active()->get();
        return view('frontend.admission.programs', compact('programs'));
    }
    
    public function apply($slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();
        
        if ($program->status !== 'open') {
            return redirect()->route('admission.programs')->with('error', 'Admission is not open for this program.');
        }
        
        return view('frontend.admission.apply', compact('program'));
    }
    
    public function submitApplication(Request $request, $slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();
        
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'gender' => 'required',
            'date_of_birth' => 'required',
            'nationality' => 'required',
            'present_address' => 'required',
            'permanent_address' => 'required',
            'ssc_gpa' => 'nullable|numeric|min:0|max:5',
            'hsc_gpa' => 'nullable|numeric|min:0|max:5',
        ]);
        
        $applicationId = 'IICT-' . strtoupper(Str::random(8));
        
        Application::create([
            'application_id' => $applicationId,
            'program_id' => $program->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'nationality' => $request->nationality,
            'present_address' => $request->present_address,
            'permanent_address' => $request->permanent_address,
            'ssc_gpa' => $request->ssc_gpa,
            'hsc_gpa' => $request->hsc_gpa,
            'board_ssc' => $request->board_ssc,
            'board_hsc' => $request->board_hsc,
            'year_ssc' => $request->year_ssc,
            'year_hsc' => $request->year_hsc,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);
        
        return redirect()->route('admission.index')->with('success', "Application submitted successfully! Your Application ID is: {$applicationId}");
    }
    
    public function checkStatus(Request $request)
    {
        $request->validate([
            'application_id' => 'required',
            'email' => 'required|email',
        ]);
        
        $application = Application::where('application_id', $request->application_id)
            ->where('email', $request->email)
            ->first();
        
        if (!$application) {
            return redirect()->back()->with('error', 'Application not found. Please check your application ID and email.');
        }
        
        return view('frontend.admission.status', compact('application'));
    }
}
