<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Blog;
use App\Models\Inquiry;
use App\Models\Client;
use App\Models\EmployerInquiry;
use App\Models\Functions;
use App\Models\JobPosting;
use App\Models\JobApplication;
use App\Models\JobSeeker;
use App\Models\SectorMaster;
use App\Models\SpecialtyMaster;
use App\Models\SubSectorDetail;
use App\Models\SubSpecialityDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class FrontController extends Controller
{
    public function index(Request $request)
    {
        try {
            $specialities = SpecialtyMaster::orderBy('iSpecialtyId', 'desc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->take(8)
                ->get();
            $clients  = Client::orderBy('id', 'desc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->take(8)
                ->get();
            $blogs = Blog::orderBy('iBlogId', 'desc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->take(8)
                ->get();
            $sectors = SectorMaster::orderBy('sequence_no', 'asc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->take(8)
                ->get();

            return view('frontview.index', compact('specialities', 'clients', 'blogs', 'sectors'));
        } catch (\Throwable $th) {
            Log::error('Home Page Error: ' . $th->getMessage(), [
                'exception' => $th
            ]);
            return redirect()->back()->withInput()->with('error', 'Failed to load homepage. Please try again.');
        }
    }

    public function about(Request $request)
    {
        try {
            $clients  = Client::orderBy('id', 'desc')->take(6)->get();

            return view('frontview.about', compact('clients'));
        } catch (\Throwable $th) {
            Log::error('About Page Error: ' . $th->getMessage(), [
                'exception' => $th
            ]);
            return redirect()->back()->withInput()->with('error', 'Failed to load about page.');
        }
    }

    public function contactus(Request $request)
    {
        try {
            return view('frontview.contact');
        } catch (\Throwable $th) {
            Log::error('Contact Page Load Error: ' . $th->getMessage(), [
                'exception' => $th
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to load contact page. Please try again.');
        }
    }

    public function contact_us_store(Request $request)
    {
        $request->validate(
            [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'subject' => 'required|string|max:255',
                'email' => 'required|email',
                'message' => 'required|string',
                'captcha' => 'required|captcha'
            ],
            [
                'captcha.captcha' => 'Invalid captcha code.'
            ]
        );

        $data = array(
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'subject' => $request->subject,
            'email' => $request->email,
            'message' => $request->message,
            "strIp" => $request->ip(),
            "created_at" => now()
        );
        Inquiry::create($data);

        $SendEmailDetails = DB::table('sendemaildetails')->where(['id' => 4])->first();

        if ($SendEmailDetails) {
            $msg = [
                'FromMail' => $SendEmailDetails->strFromMail,
                'Title' => $SendEmailDetails->strTitle,
                'ToEmail' => $SendEmailDetails->ToMail,
                'Subject' => $SendEmailDetails->strSubject
            ];

            // ✅ Send email
            $mail = Mail::send('emails.contactemail', ['data' => $data], function ($message) use ($msg) {
                $message->from($msg['FromMail'], $msg['Title']);
                $message->to($msg['ToEmail'])->subject($msg['Subject']);

                // Add CC
                // $message->cc('dev2.apolloinfotech@gmail.com');
            });
        }

        return redirect()->route('front.thank_you');
    }

    public function refreshCaptcha()
    {
        try {
            return response()->json(['captcha' => captcha_img()]);
        } catch (\Throwable $th) {
            Log::error('Captcha Refresh Error: ' . $th->getMessage(), [
                'exception' => $th
            ]);
            return response()->json(['error' => 'Failed to refresh captcha.'], 500);
        }
    }

    public function blogs()
    {
        try {
            $blogs = Blog::orderBy('iBlogId', 'desc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->paginate(10);

            $latest_blogs = Blog::orderBy('iBlogId', 'desc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->take(3)
                ->get();

            return view('frontview.blogs', compact('latest_blogs', 'blogs'));
        } catch (\Throwable $th) {
            Log::error('Blog Listing Error: ' . $th->getMessage(), [
                'exception' => $th
            ]);
            return redirect()->back()->with('error', 'Unable to load blogs. Please try again later.');
        }
    }

    public function blog_detail(Request $request, $id)
    {
        try {

            $blog = Blog::where(['iStatus' => 1, 'isDelete' => 0, 'strSlug' => $id])->first();

            if (!$blog) {
                return redirect()->back()->with('error', 'Blog not found.');
            }

            $latest_blogs = Blog::orderBy('iBlogId', 'desc')
                ->take(3)
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->where('strSlug', '!=', $id)
                ->get();

            $related_blogs = Blog::orderBy('iBlogId', 'desc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->where('strSlug', '!=', $id)
                ->take(6)
                ->get();

            return view('frontview.blog_detail', compact('blog', 'latest_blogs', 'related_blogs'));
        } catch (\Throwable $th) {
            Log::error('Blog Detail Page Error: ' . $th->getMessage(), [
                'slug' => $id,
                'exception' => $th
            ]);
            return redirect()->back()->with('error', 'Unable to load blog details. Please try again.');
        }
    }

    public function career(Request $request)
    {
        try {
            $query = JobPosting::select(
                'job_posting.*',
                'functions.functionName',
                'sector_master.strSectorName'
            )
                ->orderBy('job_posting.job_title', 'asc')
                ->where(['job_posting.iStatus' => 1, 'job_posting.isDelete' => 0])
                ->leftJoin('functions', 'functions.functionId', '=', 'job_posting.function_id')
                ->leftJoin('sector_master', 'sector_master.iSectorId', '=', 'job_posting.sector_id');

            // ✅ Apply filters
            if ($request->filled('function_id')) {
                $query->where('job_posting.function_id', $request->function_id);
            }

            if ($request->filled('sector_id')) {
                $query->where('job_posting.sector_id', $request->sector_id);
            }

            if ($request->filled('keyword')) {
                $query->where('job_posting.job_title', 'LIKE', '%' . $request->keyword . '%');
            }

            $careers = $query->paginate(10)->withQueryString();

            $functions = Functions::orderBy('functionName', 'asc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->get();

            $sectors = SectorMaster::orderBy('strSectorName', 'asc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->get();

            return view('frontview.career', compact('functions', 'sectors', 'careers'));
        } catch (\Throwable $th) {
            Log::error('Career Load Error: ' . $th->getMessage(), [
                'exception' => $th
            ]);

            return redirect()->back()->with('error', 'Failed to load careers.');
        }
    }

    public function career_apply(Request $request, $slug)
    {
        try {
            $functions = Functions::orderBy('functionName', 'asc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->get();

            $sectors =  SectorMaster::orderBy('strSectorName', 'asc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->get();

            $job = JobPosting::where('strSlug', $slug)->firstOrFail();

            return view('frontview.career_apply', compact('functions', 'sectors', 'job'));
        } catch (\Throwable $th) {
            Log::error('Career Apply Load Error: ' . $th->getMessage(), [
                'exception' => $th
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to load job application page. Please try again.');
        }
    }

    public function job_apply(Request $request)
    {
        $request->validate(
            [
                'first_name'        => 'required|string|max:255',
                'last_name'         => 'required|string|max:255',
                'date_of_birth'     => 'required|date',
                'email'             => 'required|email',
                'phone'             => 'required|digits:10',
                'state'             => 'required|string|max:255',
                'city'              => 'required|string|max:255',
                'education'         => 'nullable|string|max:255',
                'experience_years'  => 'nullable|numeric',
                'current_ctc'       => 'required|numeric',
                'expected_ctc'      => 'required|numeric',
                'last_company_name' => 'nullable|string|max:255',
                'last_designation'  => 'nullable|string|max:255',
                'function'          => 'required|string|max:255',
                'sector'            => 'required|string|max:255',
                'bio'               => 'nullable|string|max:800',
                'resume'            => 'required|file|mimes:pdf,doc,docx|max:2048',
            ],
        );

        if ($request->hasFile('resume')) {
            $filename = time() . '.' . $request->resume->extension();
            $request->resume->move(base_path('../public_html/pharma_jobs/resumes'), $filename);
            $resumePath = $filename;
        }

        $job = JobPosting::where('job_id', $request->job_posting_id)->first();
        $Name = $request->first_name . ' ' . $request->last_name;
        $jobApp = JobApplication::create([
            'job_posting_id'        => $request->job_posting_id ?? 0,
            'first_name'        => $request->first_name,
            'last_name'         => $request->last_name,
            'date_of_birth'     => $request->date_of_birth,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'state'             => $request->state,
            'city'              => $request->city,
            'education'         => $request->education,
            'experience_years'  => $request->experience_years,
            'current_ctc'       => $request->current_ctc,
            'expected_ctc'      => $request->expected_ctc,
            'last_company_name' => $request->last_company_name,
            'last_designation'  => $request->last_designation,
            'function'          => $request->function,
            'sector'            => $request->sector,
            'bio'               => $request->bio,
            'resume'            => $resumePath,
        ]);

        $SendEmailDetails = DB::table('sendemaildetails')->where(['id' => 8])->first();
        if ($SendEmailDetails) {
            $msg = [
                'FromMail' => $SendEmailDetails->strFromMail,
                'Title'    => $SendEmailDetails->strTitle,
                'ToEmail'  => $SendEmailDetails->ToMail,
                'Subject'  => "Job Applyed for " . $job->job_title
            ];

            Mail::send('emails.job_application', ['data' => $jobApp], function ($message) use ($msg, $resumePath,  $Name) {
                $message->from($msg['FromMail'], $msg['Title']);
                $message->to($msg['ToEmail'])->subject($msg['Subject']);

                // Add CC
                // $message->cc('dev2.apolloinfotech@gmail.com'); // Add CC email

                // ✅ Attach the resume from the correct path
                $root = $_SERVER['DOCUMENT_ROOT'];
                $resumePath = $root . '/pharma_jobs/resumes/' . $resumePath;
                if (file_exists($resumePath)) {
                    $message->attach($resumePath, [
                        'as' => 'Resume_' . $Name . '.' . pathinfo($resumePath, PATHINFO_EXTENSION),
                        'mime' => \Illuminate\Support\Facades\File::mimeType($resumePath),
                    ]);
                }
            });
        }

        return redirect()->route('front.thank_you');
    }

    public function employer(Request $request)
    {
        try {
            $functions = Functions::orderBy('functionName', 'asc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->get();

            $sectors =  SectorMaster::orderBy('strSectorName', 'asc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->get();

            return view('frontview.employer', compact('functions', 'sectors'));
        } catch (\Throwable $th) {
            Log::error('Contact Page Load Error: ' . $th->getMessage(), [
                'exception' => $th
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to load contact page. Please try again.');
        }
    }


    public function employer_apply(Request $request)
    {
        $request->validate(
            [
                'name'        => 'required|string|max:255',
                'company_name'         => 'nullable|string|max:255',
                'location'     => 'nullable|string|max:255',
                'email'             => 'required|email',
                'mobile'             => 'required|digits:10',
                'remark'             => 'nullable|string|max:255',
                'isAgree'              => 'required|string|max:255'
            ]
        );

        $data = array(
            'name'  => $request->name,
            'company_name'   => $request->company_name,
            'location'  => $request->location,
            'email'     => $request->email,
            'mobile'             => $request->mobile,
            'remark'             => $request->remark,
            'isAgree'              => $request->isAgree == "on" ? '1' : 0
        );
        EmployerInquiry::create($data);


        // ✅ Optional Email Notification
        $SendEmailDetails = DB::table('sendemaildetails')->where(['id' => 9])->first();
        if ($SendEmailDetails) {
            $msg = [
                'FromMail' => $SendEmailDetails->strFromMail,
                'Title'    => $SendEmailDetails->strTitle,
                'ToEmail'  => $SendEmailDetails->ToMail,
                'Subject'  => $SendEmailDetails->strSubject
            ];

            Mail::send('emails.employer', ['data' => $data], function ($message) use ($msg) {
                $message->from($msg['FromMail'], $msg['Title']);
                $message->to($msg['ToEmail'])->subject($msg['Subject']);

                // Add CC
                // $message->cc('dev2.apolloinfotech@gmail.com'); // Add CC email
            });
        }

        return redirect()->route('front.thank_you');
    }


    public function jobseeker(Request $request)
    {
        try {
            $functions = Functions::orderBy('functionName', 'asc')
                ->where(['iStatus' => 1, 'isDelete' => 0])
                ->get();

            return view('frontview.jobseeker', compact('functions'));
        } catch (\Throwable $th) {
            Log::error('Jobseeker Apply Load Error: ' . $th->getMessage(), [
                'exception' => $th
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to load job application page. Please try again.');
        }
    }

    public function jobseeker_apply(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email',
            'date_of_birth'         => 'required|date',
            'gender'                => 'required|string|in:Male,Female,Other',
            'phone'                 => 'required|digits:10',
            'qualification'         => 'required|string|max:255',
            'total_experience_years' => 'nullable|numeric|min:0',
            'current_location'      => 'required|string|max:255',
            'function'              => 'required',
            'current_company'       => 'nullable|string|max:255',
            'current_position'      => 'nullable|string|max:255',
            'current_ctc'           => 'nullable|numeric',
            'expected_ctc'          => 'nullable|numeric',
            'preferred_location'    => 'nullable|string|max:255',
            'previous_employer'     => 'nullable|string|max:255',
            'resume'                => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $filename = time() . '.' . $request->resume->extension();

            // Build absolute path using $_SERVER['DOCUMENT_ROOT']
            $root = $_SERVER['DOCUMENT_ROOT'];
            $destinationPath = $root . '/pharma_jobs/resumes/';

            // Ensure directory exists
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $request->resume->move($destinationPath, $filename);
            $resumePath = $filename;
        }

        // ✅ Save to DB
        $jobSeeker = JobSeeker::create([
            'name'                   => $request->name,
            'email'                  => $request->email,
            'date_of_birth'          => $request->date_of_birth,
            'gender'                 => $request->gender,
            'phone'                  => $request->phone,
            'qualification'          => $request->qualification,
            'total_experience_years' => $request->total_experience_years,
            'current_location'       => $request->current_location,
            'function'               => $request->function,
            'current_company'        => $request->current_company,
            'current_position'       => $request->current_position,
            'current_ctc'            => $request->current_ctc,
            'expected_ctc'           => $request->expected_ctc,
            'preferred_location'     => $request->preferred_location,
            'previous_employer'      => $request->previous_employer,
            'resume'                 => $resumePath,
        ]);

        // ✅ Optional: Email Notification
        $SendEmailDetails = DB::table('sendemaildetails')->where(['id' => 10])->first();
        if ($SendEmailDetails) {
            $msg = [
                'FromMail' => $SendEmailDetails->strFromMail,
                'Title'    => $SendEmailDetails->strTitle,
                'ToEmail'  => $SendEmailDetails->ToMail,
                'Subject'  => $SendEmailDetails->strSubject
            ];

            Mail::send('emails.job_seeker', ['data' => $jobSeeker], function ($message) use ($msg, $resumePath, $jobSeeker) {
                $message->from($msg['FromMail'], $msg['Title']);
                $message->to($msg['ToEmail'])->subject($msg['Subject']);

                if ($resumePath) {
                    $root = $_SERVER['DOCUMENT_ROOT'];
                    $resumeFullPath = $root . '/pharma_jobs/resumes/' . $resumePath;

                    if (file_exists($resumeFullPath)) {
                        $message->attach($resumeFullPath, [
                            'as'  => 'Resume_' . $jobSeeker->name . '.' . pathinfo($resumeFullPath, PATHINFO_EXTENSION),
                            'mime' => mime_content_type($resumeFullPath),
                        ]);
                    }
                }
            });
        }

        return redirect()->route('front.thank_you');
    }




    public function service_list(Request $request)
    {
        try {
            $services = SpecialtyMaster::where(['isDelete' => 0])->paginate(10);

            return view('frontview.services_list', compact('services'));
        } catch (\Throwable $th) {
            Log::error('Service List Error: ' . $th->getMessage(), [
                'request' => $request->all(),
                'exception' => $th
            ]);
            return redirect()->back()->withInput()->with('error', 'Something went wrong while loading the service list.');
        }
    }

    public function service_detail(Request $request, $slug)
    {
        try {
            $service = SpecialtyMaster::where(['isDelete' => 0, 'strSlug' => $slug])->first();

            $subservices = SubSpecialityDetail::where([
                'isDelete' => 0,
                'iSpecialtyId' => $service->iSpecialtyId
            ])->paginate(10);

            return view('frontview.services_detail', compact('service', 'subservices'));
        } catch (\Throwable $th) {
            Log::error('Service Detail Page Error: ' . $th->getMessage(), [
                'serviceid' => $slug,
                'exception' => $th
            ]);
            return redirect()->back()->withInput()->with('error', 'Something went wrong while loading the service details.');
        }
    }

    public function sector_detail(Request $request, $slug)
    {
        try {
            $sector = SectorMaster::where(['isDelete' => 0, 'strSlug' => $slug])->first();

            $sector_details = SubSectorDetail::where([
                'isDelete' => 0,
                'iSectorId' => $sector->iSectorId
            ])->paginate(10);

            return view('frontview.sector_detail', compact('sector', 'sector_details'));
        } catch (\Throwable $th) {
            Log::error('Case Study Detail Page Error: ' . $th->getMessage(), [
                'caseid' => $slug,
                'exception' => $th
            ]);
            return redirect()->back()->withInput()->with('error', 'Something went wrong while loading the case study details.');
        }
    }

    public function thank_you(Request $request)
    {
        try {
            return view('frontview.thankyou');
        } catch (\Throwable $th) {
            Log::error('Contact Page Load Error: ' . $th->getMessage(), [
                'exception' => $th
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to load contact page. Please try again.');
        }
    }
}
