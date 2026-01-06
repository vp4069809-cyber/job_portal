<?php

namespace App\Http\Controllers;

use App\Mail\JobNotificationEMail;
use App\Models\Category;
use App\Models\JobType;
use App\Models\Job;
use App\Models\User;
use App\Models\SavedJob;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class JobsController extends Controller
{
    //this method will create jobs page
    public function index(Request $request){
        
        $categories = Category::where('status',1)->get();

        $jobTypes = JobType::where('status',1)->get();

        $jobs = Job::where('status',1);
        
        //Search using keyword
        if(!empty($request->keyword)){
            $jobs = $jobs->where(function($query) use ($request){
                $query->orWhere('title','like','%'.$request->keyword.'%');
                $query->orWhere('keywords','like','%'.$request->keyword.'%');
            });
        }
        //Search using location
        if(!empty($request->location)){
            $jobs = $jobs->where('location',$request->location);
        }

        //Search using Category
        if(!empty($request->category)){
             $jobs = $jobs->where('category_id',$request->category);
        }

        //Search using jobType
         $jobTypeArray = [];
        if(!empty($request->job_type)){
           $jobTypeArray = explode(',',$request->job_type);
             $jobs = $jobs->whereIn('job_type_id',$jobTypeArray);
        }

         if(!empty($request->experience)){
        //    $jobTypeArray = explode(',',$request->experience);
             $jobs = $jobs->where('experience',$request->experience);
        }

        $jobs = $jobs->with(['jobType','category']);
        
        if($request->sort == '0'){
            $jobs = $jobs->orderBy('created_at','ASC');
        }else{
            $jobs = $jobs->orderBy('updated_at','DESC');
        }
        
       

        $jobs = $jobs->paginate(9);


        return view('front.jobs',[
            'categories' => $categories,
            'jobTypes' =>   $jobTypes,
            'jobs' => $jobs,
            'jobTypeArray' => $jobTypeArray,
        ]);
    }

    //This method will show job detail page
    public function detail($id){
       $job = Job::where([
            'id' => $id,
            'status' => 1
             ])->with(['jobType','category'])->first();
  
        if($job == null){
            abort(404);
        }

       $count = 0;
     if(Auth::user()){

        $count = SavedJob::where([
            'user_id' => Auth::user()->id,
            'job_id' => $id
        ])->count();

        }

        //fetch  applicants

        $applications = JobApplication::where('job_id',$id)->with('user')->get();

        return view('front.jobDetail',[
            'job' => $job,
            'count' => $count,
            'applications' => $applications,
        ]);
    }

    public function applyJob(Request $request){
        $id = $request->id;
        // dd($id);
        $job = Job::where('id',$id)->first();
        // dd($job);

        if($job==null){
            session()->flash('error','This Job not found');
            return response()->json([
                'status' => false,
                'message' => 'Job does not exist'
            ]);
        }
        // you can not apply your own job
        $employer_id = $job->user_id;

        if($employer_id == Auth::user()->id){
            session()->flash('error',' you can not apply your own job');
            return response()->json([
                'status' => false,
                'message' => ' you can not apply your own job'
            ]);
        }

        // you can not apply on a job twise
        $jobApplicationCount = JobApplication::where(['user_id'=>Auth::user()->id ,'job_id' => $id])->count();

        if($jobApplicationCount>0){
           session()->flash('error','You are already apply this job');
            return response()->json([
                'status' => false,
                'message' => 'You are already apply this job'
            ]); 
        }

        $application = new JobApplication();
        $application->job_id = $id;
        $application->user_id = Auth::user()->id;
        $application->employer_id = $employer_id;
        $application->applied_date = now();
        $application->save();

        // send email notification
        $employer = User::where('id',$employer_id)->first();
        $mailData = [
            'employer' => $employer,
            'user' => Auth::user(),
            'job' => Auth::user(),
        ];
        
        Mail::to( $employer->email)->send(new JobNotificationEMail($mailData));
        
        session()->flash('success','You have successfully applied');
            return response()->json([
                'status' => true,
                'message' => 'You have successfully applied'
            ]);

    }


    public function savedJob(Request $request){
        $id = $request->id;
        $job = Job::find($id);

        if($job == null){
            session()->flash('error','Job not found');
             return response()->json([
                'status' => false,
            ]);
        }

        // Check if user already saved this job

       $count = SavedJob::where([
            'user_id' => Auth::user()->id,
            'job_id' => $id
        ])->count();

        if($count>0){
            session()->flash('error','this job is already seved');
             return response()->json([
                'status' => false,
            ]);
        }
        $savedJob = new SavedJob();
        $savedJob->job_id = $id;
        $savedJob->user_id = Auth::user()->id;
        $savedJob->save();

        session()->flash('success','You have successfully saved the job');
             return response()->json([
                'status' => true,
            ]);
    }
}
