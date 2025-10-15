<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobSeeker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class JobSeekerController extends Controller
{
    public function index(Request $request)
    {
        $query = JobSeeker::with('functions');
    
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
        }
    
        $jobSeekers = $query->orderByDesc('id')->paginate(10);
    
        return view('admin.job_seekers.index', compact('jobSeekers'));
    }


    public function show($id)
    {
        $jobSeeker = JobSeeker::findOrFail($id);
        return view('admin.job_seekers.show', compact('jobSeeker'));
    }

    public function destroy($id)
    {
        $jobSeeker = JobSeeker::findOrFail($id);

        // delete resume file if exists
        if ($jobSeeker->resume && File::exists(public_path('uploads/resumes/' . $jobSeeker->resume))) {
            File::delete(public_path('uploads/resumes/' . $jobSeeker->resume));
        }

        $jobSeeker->delete();
        return back()->with('success', 'Job Seeker deleted successfully');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
    
        if (!is_array($ids) || empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'No items selected.'
            ], 422);
        }
    
        try {
            DB::beginTransaction();
    
            $seekers = JobSeeker::whereIn('id', $ids)->get();
    
            foreach ($seekers as $jobSeeker) {
                if (!empty($jobSeeker->resume)) {
                    $path = public_path('uploads/resumes/' . $jobSeeker->resume);
                    if (File::exists($path)) {
                        File::delete($path);
                    }
                }
                $jobSeeker->delete();
            }
    
            DB::commit();
    
            return response()->json([
                'success' => true,
                'deleted_ids' => array_map('intval', $ids),
                'message' => 'Selected job seekers deleted successfully.'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error deleting job seekers: ' . $e->getMessage()
            ], 500);
        }
    }

}
