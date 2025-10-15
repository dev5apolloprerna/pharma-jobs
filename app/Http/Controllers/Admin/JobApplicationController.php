<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Functions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobApplicationController extends Controller
{
   public function index(Request $request)
    {
        // dropdown list
        $functions =Functions::where(['iStatus' => 1, 'isDelete' => 0])
            ->orderBy('functionName')
            ->pluck('functionName', 'functionId');
    
        $query =JobApplication::with('functions');
    
        // text filters
        if ($request->filled('name')) {
            $name = $request->name;
            $query->where(function($q) use ($name) {
                $q->where('first_name', 'like', "%{$name}%")
                  ->orWhere('last_name', 'like', "%{$name}%");
            });
        }
        if ($request->filled('phone'))   $query->where('phone', 'like', "%{$request->phone}%");
        if ($request->filled('email'))   $query->where('email', 'like', "%{$request->email}%");
        if ($request->filled('city'))    $query->where('city',  'like', "%{$request->city}%");
    
        // dropdown filter (function id)
        if ($request->filled('function_id')) {
            // If you store the id in job_applications.function
            $query->where('function', (int) $request->function_id);
    
            // If you ever store text instead, use whereHas on relation:
            // $query->whereHas('functions', fn($q) => $q->where('functionId', (int) $request->function_id));
        }
    
        $jobApps = $query->orderByDesc('id')->paginate(10)->withQueryString();
    
        return view('admin.job_applications.index', compact('jobApps', 'functions'));
    }
    
    public function show($id)
    {
        $app =JobApplication::with('functions')->findOrFail($id);
        return view('admin.job_applications.show', compact('app'));
    }


    public function destroy($id, Request $request)
    {
        $job = JobApplication::where('isDelete', 0)->findOrFail($id);
        $job->delete();

        if ($request->expectsJson()) {
            return response()->json(['status' => true, 'message' => 'Application deleted.']);
        }
        return back()->with('success', 'Application deleted.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []); // works for JSON or form-encoded
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['status' => false, 'message' => 'Select at least one record.'], 422);
        }

        JobApplication::whereIn('id', $ids)->where('isDelete', 0)->delete();

        if ($request->expectsJson()) {
            return response()->json(['status' => true, 'message' => 'Selected applications deleted.']);
        }
        return back()->with('success', 'Selected applications deleted.');
    }

}
