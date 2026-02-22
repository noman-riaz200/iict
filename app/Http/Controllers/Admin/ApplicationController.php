<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Program;
use Illuminate\Support\Facades\File;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $programs = Program::where('status', 'open')->get();
        $applications = Application::query();
        
        if (request('program_id')) {
            $applications->where('program_id', request('program_id'));
        }
        
        if (request('status')) {
            $applications->where('status', request('status'));
        }
        
        $applications = $applications->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.applications.index', compact('applications', 'programs'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $application = Application::findOrFail($id);
        return view('admin.applications.show', compact('application'));
    }

    /**
     * Update the specified resource status.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,accepted,rejected',
            'remarks' => 'nullable',
        ]);

        $application = Application::findOrFail($id);
        $application->status = $request->status;
        $application->remarks = $request->remarks;
        $application->save();

        return back()->with('success', 'Application status updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $application = Application::findOrFail($id);
        
        // Delete photo if exists
        if ($application->photo && File::exists(public_path('assets/applications/' . $application->photo))) {
            File::delete(public_path('assets/applications/' . $application->photo));
        }
        
        $application->delete();
        
        return redirect()->route('admin.applications.index')->with('success', 'Application deleted successfully');
    }

    /**
     * Export applications to CSV
     */
    public function export()
    {
        $applications = Application::with('program')->get();
        
        $filename = 'applications_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($applications) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, [
                'Application ID',
                'Name',
                'Email',
                'Phone',
                'Program',
                'SSC GPA',
                'HSC GPA',
                'Status',
                'Date'
            ]);
            
            // Data rows
            foreach ($applications as $app) {
                fputcsv($file, [
                    $app->application_id,
                    $app->first_name . ' ' . $app->last_name,
                    $app->email,
                    $app->phone,
                    $app->program->name ?? 'N/A',
                    $app->ssc_gpa,
                    $app->hsc_gpa,
                    $app->status,
                    $app->created_at->format('Y-m-d')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
