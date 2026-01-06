<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobType;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(){
        $jobs = Job::orderBy('created_at','DESC')->with('user','applications')->paginate(5);
        // dd($jobs);
        return view('admin.jobs.list',[
            'jobs' => $jobs,
        ]);
    }

    public function edit($id){
        $job = Job::findOrFail($id);
        $categories = Category::orderBy('name','ASC')->get();
        $JobTypes = JobType::orderBy('name','ASC')->get();
        return view('admin.jobs.edit',[
            'job' => $job,
            'categories' => $categories,
            'JobTypes' => $JobTypes,
        ]);
    }

     public function update(Request $request,$id){
        $rules = [
            'title' => 'required|min:10|max:200',
            'category' => 'required',
            'jobType' => 'required',
            'vacancy' => 'required|integer',
            'location' => 'required|max:80',
            'description' => 'required',
            'company_name' => 'required|max:50',
        ];
        $validator = Validator::make($request->all(),$rules);

        if($validator->passes()){

           $job = Job::find($id);
           $job->title = $request->title;
           $job->category_id = $request->category;
           $job->job_type_id = $request->jobType;
           $job->vacancy = $request->vacancy;
           $job->salary = $request->salary;
           $job->location = $request->location;
           $job->description = $request->description;
           $job->benefits = $request->benefits;
           $job->responsibility = $request->responsibility;
           $job->qualifications = $request->qualifications;
           $job->experience = $request->experience;
           $job->keywords = $request->keywords;
           $job->company_name = $request->company_name;
           $job->company_location = $request->company_location;
           $job->company_website = $request->website;
           $job->status = $request->status;
           $job->isFeatured =(!empty($request->isFeatured) ?  $request->isFeatured:0);
           $job->save();

            session()->flash('success','job updated successfully');

            return response()->json([
                'status' => true,
                'errors' => [],
            ]);

        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }
    }

    public function destroy(Request $request){
        $id = $request->id;
        $job = Job::find($id);

        if($job == null){
            session()->flash('error','Job not found');
            return response()->json([
                'status' => false,
            ]);
        }

        $job->delete();
        session()->flash('success','Job deleted successfully');
        return response()->json([
            'status' => true,
        ]);
    }
}
