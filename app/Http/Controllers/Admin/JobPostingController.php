<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\JobPosting;
use App\Models\SectorMaster;
use App\Models\Functions;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobPostingController extends Controller
{
    public function index(Request $request)
    {
        $query = JobPosting::with('sector')->where('isDelete', 0);

        if ($s = $request->get('search')) {
            $query->where(function ($q) use ($s) {
                $q->where('job_title', 'like', "%{$s}%")
                  ->orWhere('location', 'like', "%{$s}%")
                  ->orWhere('salary_range', 'like', "%{$s}%");
            });
        }

        if ($sectorId = $request->get('sector_id')) {
            $query->where('sector_id', $sectorId);
        }

        $jobs = $query->orderByDesc('job_id')->paginate(10)->appends($request->query());
        $sectors = SectorMaster::where(['iStatus' => 1])->orderBy('strSectorName')->get(['iSectorId','strSectorName']);
        $function = Functions::where(['iStatus' => 1])->orderBy('functionName')->get(['functionId','functionName']);

        return view('admin.jobs.index', compact('jobs', 'sectors','function'));
    }

    /**
     * Combined Add/Edit form view
     * GET /admin/jobs/form  (create)
     * GET /admin/jobs/form/{job} (edit)
     */
   public function form(?JobPosting $job = null)
{
    $sectors = SectorMaster::where(['iStatus' => 1])->orderBy('strSectorName')->get(['iSectorId','strSectorName']);
    $function = Functions::where(['iStatus' => 1])->orderBy('functionName')->get(['functionId','functionName']);

    $mode = $job && $job->exists ? 'edit' : 'add';
    return view('admin.jobs.form', compact('job', 'sectors', 'mode','function'));
}


    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['strSlug'] = Str::slug($request->job_title);
        $data['iStatus'] = $request->boolean('iStatus') ? 1 : 0;

        JobPosting::create($data);

        return redirect()->route('admin.jobs.index')->with('success', 'Job created successfully.');
    }

    public function update(Request $request, JobPosting $job)
    {
        $data = $this->validateData($request);
        $data['strSlug'] = Str::slug($request->job_title);
        $data['iStatus'] = $request->boolean('iStatus') ? 1 : 0;

        $job->update($data);

        return redirect()->route('admin.jobs.index')->with('success', 'Job updated successfully.');
    }

    public function destroy(JobPosting $job)
    {
        $job->update(['isDelete' => 1]);
        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []); // expecting "ids" from AJAX
    
        if (!is_array($ids) || empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'Please select at least one job to delete.'
            ], 422);
        }
    
        try {
            // soft delete by marking isDelete = 1
            JobPosting::whereIn('job_id', $ids)->update(['isDelete' => 1]);
    
            return response()->json([
                'success' => true,
                'deleted_ids' => $ids,
                'message' => 'Selected jobs deleted successfully.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting jobs: ' . $e->getMessage()
            ], 500);
        }
    }


    private function validateData(Request $request)
    {
        return $request->validate([
            'job_title'       => 'required|string|max:100',
            'location'        => 'required|string|max:255',
            'sector_id'       => 'required|integer',
            'function_id'     => 'required|integer',
            'salary_range'    => 'required|string|max:200',
            'job_description' => 'required|string',
        ]);
    }
}
