<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordEmail;
use App\Models\Category;
use App\Models\JobType;
use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\SavedJob;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AccountController extends Controller
{   
    //this method will show user registration page
    public function registration(){
        return view('front.account.registration');
    }

    //this method will save a user
    public function  processRegistration(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5|same:confirm_password',
            'confirm_password' => 'required',
        ]);

        if($validator->passes()){
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->save();

            session()->flash('success','you have registerd successfully');

             return response()->json([
                'status' => true,
                'error' => []
            ]);

        }else{
            return response()->json([
                'status' => false,
                'error' => $validator->errors()
            ]);
        }
    }
     //this method will show user login page
    public function login(){
         return view('front.account.login');
    }

    public function authenticate(Request $request){
        // Validation rules
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // If validation fails
        if ($validator->fails()) {
            return redirect()->route('account.login')
                ->withErrors($validator) // field-specific errors
                ->withInput($request->only('email'));
        }

        // Try to login user
        if (Auth::attempt([
            'email'    => $request->email,
            'password' => $request->password
        ])) {
            return redirect()->route('account.profile')
                ->with('success', 'You are logged in successfully!');
        }

        // If credentials don't match
        return redirect()->route('account.login')
            ->withErrors(['error' => 'Credentials not matched'])
            ->withInput($request->only('email'));

    }

    public function profile(){
        $id = Auth::user()->id;
        $user = User::where('id',$id)->first();
        return view('front.account.profile',compact('user'));
    }

    public function updateProfile(Request $request){
        $id = Auth::user()->id;
        $validator = Validator::make($request->all(),[
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,'.$id.',id',
        ]);


        if($validator->passes()){
            
            $user = User::find($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->mobile = $request->mobile;
            $user->designation = $request->designation;
            $user->save();

            session()->flash('success','profile Updated');
              return response()->json([
                'status' => true,
                'errors' =>[],
            ]);

        }else{
            return response()->json([
                'status' => false,
                'errors' =>$validator->errors(),
            ]);
        }
    }
    public function logout(){
        Auth::logout();

        return redirect()->route('account.login');

    }

    public function updateProfilePic(Request $request){
        $id = Auth::user()->id;
       $validator = Validator::make($request->all(),[
        'image' => 'required|image',
       ]);

       if($validator->passes()){

        $image = $request->image;
        $text = $image->getClientOriginalExtension();
        $imageName = $id."-".time().".".$text;
        $image->move(public_path('/profile_pic/'),$imageName);

        //create a small thumbnails
        $sourcePath = public_path('/profile_pic/'.$imageName);
        $manager = new ImageManager(Driver::class);
        $image = $manager->read($sourcePath);

        // crop the best fitting 5:3 (600x360) ratio and resize to 600x360 pixel
        $image->cover(150, 150);
        $image->toPng()->save(public_path('/profile_pic/thumb/'.$imageName));

        //delete old image
        File::delete(public_path('/profile_pic/thumb/'.Auth::user()->image));
        User::where('id',$id)->update([
            'image' => $imageName,
        ]);

        session()->flash('success','profile picture updated successfully');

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

    public function createJob(){
        $categories = Category::orderBy('name','ASC')->where('status',1)->get();

        $JobTypes = JobType::orderBy('name','ASC')->where('status',1)->get();
        return view('front.account.job.create',[
            'categories' => $categories ,
            'JobTypes' => $JobTypes,
        ]);
    }

    public function saveJob(Request $request){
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

           $job = new Job();
           $job->title = $request->title;
           $job->category_id = $request->category;
           $job->job_type_id = $request->jobType;
           $job->user_id = Auth::user()->id;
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
           $job->save();

            session()->flash('success','job added successfully');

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

    public function myJobs(){
        $user_id = Auth::user()->id;
      
        $jobs = Job::where('user_id',$user_id)->with('jobType')->paginate(5);
        // dd($jobs);
        return view('front.account.job.my-jobs',[
            'jobs' => $jobs,

        ]);
    }

    public function editJob(Request $request, $id){
        $categories = Category::orderBy('name','ASC')->where('status',1)->get();
        $JobTypes = JobType::orderBy('name','ASC')->where('status',1)->get();
        $job = Job::where([
            'user_id' => Auth::user()->id,
            'id' => $id,
        ])->first();

        // dd($job);
        if($job == null){
            abort(404);
        }

        return view('front.account.job.edit',[
            'categories' => $categories,
            'JobTypes' => $JobTypes,
            'job' => $job,
        ]);
    }

    public function updateJob(Request $request,$id){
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
           $job->user_id = Auth::user()->id;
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

    public function deleteJob(Request $request){
        // dd(Auth::user()->id);
        // dd($request->jobId);
        $job = Job::where([
            'user_id' => Auth::user()->id,
            'id' => $request->jobId,
        ])->first();

        if($job == null){
            session()->flash('error','Either job deleted or not found');
            return response()->json([
                'status' => true,
            ]);
        }

        Job::where('id',$request->jobId)->delete();
        session()->flash('success','job deleted successfully');
            return response()->json([
                'status' => true,
            ]);
    }

    public function myJobApplications(){
        $jobApplications = JobApplication::where('user_id',Auth::user()->id)
                                    ->with(['job','job.jobType','job.applications'])
                                    ->orderBy('created_at','DESC')
                                    ->paginate(10);

        return view('front.account.job.my-job-applications',[
            'jobApplications' => $jobApplications,
        ]);
    }

    public function removeJob(Request $request){
       $id = $request->id;
       $jobApplications = JobApplication::where([
                                    'id' => $request->id,
                                    'user_id' => Auth::user()->id
                                    ])->first();

                 if($jobApplications == null){
                    session()->flash('error','Application not found');
                    return response()->json([
                        'status' => false,
                    ]);
                 }
                 
                 JobApplication::find($id)->delete();
                 session()->flash('success','Job application removed successfully');
                 return response()->json([
                    'status' => true,
                 ]);
    }

    public function savedJobs(){
        //  $jobApplications = JobApplication::where('user_id',Auth::user()->id)
        //                             ->with(['job','job.jobType','job.applications'])
        //                             ->paginate(10);
        $savedJobs = SavedJob::where([
            'user_id' => Auth::user()->id,
        ])->with('job','job.jobTYpe','job.applications')->orderBy('created_at','DESC')->paginate(6);

        return view('front.account.job.savedJobs',[
            'savedJobs' =>$savedJobs,
        ]);
    }

     public function removeSavedJob(Request $request){
       $id = $request->id;
       $savedJob = SavedJob::where([
                                    'id' => $request->id,
                                    'user_id' => Auth::user()->id
                                    ])->first();

                 if($savedJob == null){
                    session()->flash('error','SavedJob not found not found');
                    return response()->json([
                        'status' => false,
                    ]);
                 }
                 
                 SavedJob::find($id)->delete();
                 session()->flash('success','SavedJob removed successfully');
                 return response()->json([
                    'status' => true,
                 ]);
    }

    public function updatePassword(Request $request){
        $validator = Validator::make($request->all(),[
            'old_password' => 'required',
            'new_password' => 'required|min:5',
            'confirm_password' => 'required|same:new_password',
        ]);

        // dd($validator);
        if($validator->fails()){
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }

        if(Hash::check($request->old_password,Auth::user()->password) == false){
            session()->flash('error','your old password is incorrect.');
             return response()->json([
                'status' => true,
            ]);
        }

         $user = User::find(Auth::user()->id);
         $user->password = Hash::make($request->new_password);
         $user->save();
          session()->flash('success','Password Updated successfullt');
            return response()->json([
                'status' => true,
                'errors' =>[],
            ]);   
    }

    public function forgotPassword(){

        return view('front.account.forgot-password');
    }

    public function processForgotPassword(Request $request){
        $validator = Validator::make($request->all(),[
            'email' => 'required|email|exists:users,email',
        ]);

        if($validator->fails()){
            return redirect()->route('account.forgotPassword')->withInput()->withErrors($validator);
        }

       $token = Str::random(60);

       DB::table('password_reset_tokens')->where('email',$request->email)->delete();

        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => now(),
        ]);

        //Send Email here
        $user = User::where('email',$request->email)->first();
        $mailData = [
            'token' => $token,
            'user' => $user,
            'subject' =>'You have requested to your password',
        ];
        Mail::to($request->email)->send(new ResetPasswordEmail($mailData));

        return redirect()->route('account.forgotPassword')->with('success','Reset password email has been sent your emal address. ');


    }

    public function resetPassword($tokenString){
       $token = DB::table('password_reset_tokens')->where('token',$tokenString)->first();

       if($token == null){
        return redirect()->route('account.forgotPassword')->with('error','Invalid token.');

       }

       return view('front.account.reset-password',[
        'tokenString' => $tokenString,
       ]);

    }
    public function processResetPassword(Request $request){
        $token = DB::table('password_reset_tokens')->where('token',$request->token)->first();

        if($token == null){
            return redirect()->route('account.forgotPassword')->with('error','Invalid token.');
        }

        $validator = Validator::make($request->all(),[
            'new_password' => 'required|min:5',
            'confirm_password' => 'required|same:new_password',
        ]);

        if($validator->fails()){
             return redirect()->route('account.resetPassword',$request->token)->withErrors($validator);
        }

        User::where('email',$token->email)->update([
            'password' => Hash::make($request->new_password),
        ]);

         return redirect()->route('account.login')->with('success','You have successfully change your password.');

    }
}


