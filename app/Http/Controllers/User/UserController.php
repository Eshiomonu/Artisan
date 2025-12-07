<?php

namespace App\Http\Controllers\User;

use App\Helpers\CommonHelpers;
use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Countries;
use App\Models\ArtisanAssignedSkills;
use App\Models\ArtisanGallery;
use App\Models\ArtisansAssignedSkills;
use App\Models\ArtisanServices;
use App\Models\AwardsAndCertificates;
use App\Models\BusinessCategory;
use App\Models\Category;
use App\Models\ChatMessages;
use App\Models\Education;
use App\Models\EmployerJobs;
use App\Models\Experience;
use App\Models\Invoices;
use App\Models\JobMerging;
use App\Models\States;
use App\Models\User;
use App\Models\WorkPhotos;
use App\Traits\Executable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;
use WPForms\Vendor\Stripe\Checkout\Session;

class UserController extends Controller
{
    use Executable;


    public function updateWorkType(Request $request)
    {
        $user = User::find($request->get("id"));
        $user->update(['job_preference' => $request->get('jobPreference')]);
        return Redirect::back()->with('response', 'Updated Successfully...');

    }
    public function getIndex(){

        if(Auth::user()){
            if(Auth::user()->user_status  == 0 ) {
                return back()->withInput()->with('error', "Account is disabled, contact admin");
            }else {
                return redirect()->route('user.login');
            }

        }
        return view('user.login');
    }

    public function getAdminIndex(){
        $messages = ChatMessages::where('sender_id', Auth::user()->id)->orWhere('receiver_id', Auth::user()->id)->count();
        $jobs = DB::table('job_mergings')
            ->leftJoin('employer_jobs', function($join)
            {
                $join->on('job_mergings.job_id', '=', 'employer_jobs.id');
            })
            ->where('job_mergings.user_id', '=', Auth::user()->id)
            ->orderBy("job_mergings.created_at", "DESC")
            ->count();

        $service = ArtisanServices::where('user_id', Auth::user()->id)->count();


        return view('users.dashboard', compact('service','jobs','messages'));
    }

    public function getJobs(Utils $utils){
        $jobs = $utils->getJobForUser(Auth::user()->id);
        return view('users.job',compact('jobs'));
    }

    public function getProfile(){
        $countries = \App\Models\Countries::all();
        $states = States::all();
        $categories = Category::all();
        $skills = ArtisansAssignedSkills::where("user_id", Auth::user()->id)->get();
        return view('users.profile', compact('states','categories', 'skills', 'countries'));
    }

    public function getEducation(){
        $education = Education::where('user_id', Auth::user()->id)->get();
        return view('users.education', compact('education'));
    }

    public function deleteExperience($id)
    {
        Experience::where("id", $id)->delete();
        return Redirect::back()->with("error", "Experience Deleted Successfully...");
    }
    public function getExperience(Request $request){
        $user_id = $request->get("user_id");
        $exp_id = $request->get("exp_id");
        if (!empty($user_id)){
            if (!empty($user_id) && !empty($exp_id) ){
                $exp_id = Experience::findOrFail($exp_id);
                 $experience = Experience::where('user_id', $user_id)->orderBy("id", "DESC")->get();
                return view('users.experience', compact('experience', 'user_id', 'exp_id'));
            }
            $exp_id = "";
            \Illuminate\Support\Facades\Session::put("user_id", $user_id);
            $experience = Experience::where('user_id', $user_id)->orderBy("id", "DESC")->get();
            return view('users.experience', compact('experience', 'user_id', 'exp_id'));

        }else{
            $exp_id = "";
            $user_id =  Auth::user()->id;
            $experience = Experience::where('user_id', $user_id)->orderBy("id", "DESC")->get();
            return view('users.experience', compact('experience', 'exp_id', 'user_id'));
        }
    }

    public function getCertifications(){
        $award = AwardsAndCertificates::where('user_id', Auth::user()->id)->get();
        return view('users.certifications', compact('award'));
    }

    public function getProfilePhoto(){
        return view('users.add_dp');
    }

    public function deleteWorkPhoto(Request $request)
    {
        $request->validate([
            "identity" => "required"
        ]);

        $identity = $request->get("identity");
         $data = WorkPhotos::where("identity", $identity)->first();

        if (Storage::disk('public')->exists($data->photos)) {
            Storage::disk('public')->delete($data->photos);
            WorkPhotos::where("identity", $identity)->delete();
            return back()->with('response', 'File deleted successfully.');
        } else {
            return back()->with('error', 'File not found.');
        }

    }
    public function getGallery(){

        $workPhotos  = WorkPhotos::where('user_id', Auth::user()->id)->latest()->get();
        return view('users.gallery', compact('workPhotos'));
    }

    public function UpdateGalleryPhoto(Request $request, Utils $utils) {

        // Validate the uploaded files
        $request->validate([
            'workPhotos' => "required|array|min:1",
            'workPhotos.*' => 'required|distinct|mimes:jpg,jpeg,png,pdf,doc,docx,zip|max:10240', // Example validation rules
        ],
        [
            'workPhotos.*.required' => 'Please upload a file.',
            'workPhotos.*.mimes' => 'Only JPG, JPEG, PNG, and PDF files are allowed.',
            'workPhotos.*.max' => 'Each file must be less than 10MB.',
        ]);

        $id = Auth::user()->id;
        $workPhotos = $request->file('workPhotos');

        $utils->uploadWorkPhotos($workPhotos, $id);
        return back()->withInput()->with('response','Images added to the gallery');

    }





    public function getMessages(){

        $messages = JobMerging::where('user_id',Auth::user()->id)->get();
        foreach ($messages as $row){
            $user = User::where('id',$row->employer_id)->get();
            $row["full_name"] = $user[0]["full_name"];
            $row["skills"] = $user[0]["skills"];
            $row["location_address"] =$user[0]["state"].', '.$user[0]["city"];
            $row["skillLevel"] = $user[0]["business_category"];
            $row["profile_image"] = $user[0]["profile_image"];
            $row["identity"] = $user[0]["identity"];
        }

        $messages_2 = ChatMessages::where('sender_id',Auth::user()->id)->where('receiver_id', 1)->get();
        foreach ($messages_2 as $row){
            $user = User::where('id',1)->get();
            $row["full_name"] = $user[0]["full_name"];
            $row["location_address"] =$user[0]["state"].', '.$user[0]["city"];
            $row["profile_image"] = $user[0]["profile_image"];
            $row["identity"] = $user[0]["identity"];
        }

        return view('shared.messaging.message', compact('messages','messages_2'));
    }

    public function chatMessage2(Request $request){
        $chat_mate = User::where('identity',  $request->segment(3))->get();
        $user_mate = User::where('id',  Auth::user()->id)->get();
        $message_id = $request->segment(3);

        $message_views =  ChatMessages::Where('sender_id', Auth::user()->id)
                                        ->orWhere('receiver_id',Auth::user()->id)
                                        ->orWhere('sender_id',$chat_mate[0]['id'])
                                        ->orWhere('receiver_id',$chat_mate[0]['id'])->get();
        $receiver_id = User::where('identity', $message_id)->value('id');



        return view('shared.messaging.messages_view', compact('message_views','receiver_id','message_id','chat_mate','user_mate'));
    }

    public static function getUser($user_id){
        return User::where('id', $user_id)->get();
    }


    public function getMyServices(){
        $service = ArtisanServices::where('user_id', Auth::user()->id)->get();
        return view('users.services', compact('service'));
    }

    public function getEditServices(Request $request){

        $id = $request->segment(3);
        $service = ArtisanServices::where('id',$id)->get();
        $category = BusinessCategory::all();
        return view('users.edit-services', compact('service','category'));
    }

    public function updateService(Request $request){

        $post = ArtisanServices::findOrFail($request->id);
        $post->user_id = Auth::user()->id;
        $post->title = $request->service_title;
        $post->full_name =  Auth::user()->full_name ?? null;
        $post->business_category = $request->business_category;
        $post->phone = Auth::user()->phone ?? null;
        $post->email =Auth::user()->email ?? null;
        $post->experience = $request->experience ?? null;
        $post->cost = $request->cost;
        $post->per_service = $request->per_service ?? null;
        $post->street_address = Auth::user()->location_address ?? null;
        $post->city = Auth::user()->city ?? null;
        $post->service_description = $request->service_description;
        $post->update();

        if ($post->id) {
            return back()->withInput()->with('response', 'Service added successfully');
        } else {
            return back()->withInput()->with('response', 'an error occurred');
        }

    }

    public function saveServices(Request $request){
        return $this->createArtisanServices($request);
    }

    public function addServices(){
        $category = BusinessCategory::all();
        return view('users.add-services', compact('category'));
    }


    public function getChangePassword(){
        return view('users.change-password');
    }

    public function updateExperience(Request $request)
    {

        $request->validate([
            "title" => "required",
            "role" => "required",
            "service_description" => "required",
            "start_year" => "required",
            "user_id" => "required",
            "experience_id" => "required"
        ]);

        $user_id = $request->get("user_id");
        $post = Experience::findOrFail($request->get("experience_id"));
        $post->user_id = !empty($user_id) ? $user_id : Auth::user()->id;
        $post->title = $request->title;
        $post->phone = $request->phone;
        $post->ig_handle = $request->ig_handle;
        $post->verified = $request->verified ?? 0;
        $post->purpose = $request->role;
        $post->desc = $request->service_description;
        $post->start_year = $request->start_year;
        $post->end_year = $request->end_year;
        $post->update();

        return back()->withInput()->with('response', "Updated successfully");

    }
    public function saveProfileUpdates(Request $request)
    {

        $request->validate([
           "title" => "required",
           "role" => "sometimes",
           "service_description" => "required",
           "start_year" => "required_if:type,==,experience",
           "end_year" => "required_if:type,==,experience",
        ]);

        $user_id = \Illuminate\Support\Facades\Session::get("user_id");

        switch ($request->type) {
            case  "awards" :
                $post = new AwardsAndCertificates;
                $post->user_id = Auth::user()->id;
                $post->title = $request->title;
                $post->purpose = $request->purpose;
                $post->desc = $request->service_description;
                $post->year = $request->year;
                $post->save();
                break;
            case  "education" :
                $post = new Education;
                $post->user_id = Auth::user()->id;
                $post->title = $request->title;
                $post->purpose = $request->course_name;
                $post->desc = $request->service_description;
                $post->year = $request->year;
                $post->save();
                break;
            case  "experience" :
                $post = new Experience;
                $post->user_id = !empty($user_id) ? $user_id : Auth::user()->id;
                $post->title = $request->title;
                $post->phone = $request->phone;
                $post->ig_handle = $request->ig_handle;
                $post->verified = $request->verified ?? 0;
                $post->purpose = $request->role;
                $post->desc = $request->service_description;
                $post->start_year = $request->end_year;
                $post->end_year = $request->start_year;
                $post->save();
                break;
            default:
                return back()->withInput()->with('error', "no operations");
        }
        \Illuminate\Support\Facades\Session::forget("user_id");
        return back()->withInput()->with('response', "Added successfully");
    }


    public function updateProfile(Request $request){

        $request->validate([
            "compensation_type" => "required",
            "full_name" => "required",
            "service_description"=> "required",
            "phone" => "required|numeric",
            "date_of_birth" => "required",
            "categories" => "required",
            "street_address" => "required",
            "job_preference" => "required",
            "work_experience" => "required",
            "state_area" => "required",
        ]);

        if(Auth::user()->state === $request->state){
            $state = Auth::user()->state;
        }else {
            $state = States::where('id',$request["states"])->value('name');
        }

        $file = User::where("id", Auth::user()->id)->value("resume");
        $file_path = storage_path('app/public/'. $file);
        if (is_file($file_path)){
            unlink($file_path);
        }

        $resume='';
        if($request->hasFile('resumes')){
            $utils = new Utils();
            $resume = $utils->UploadFile($request->file("resumes"), "resumes");
        }
        $logo = "";
        if($request->hasFile('logo')){
            $utils = new Utils();
            $logo = $utils->UploadFile($request->file("logo"), "logos");
        }

        $post = User::find($request->get("id"));
        $post->job_preference = $request->get("job_preference");

        $post->compensation_type = ($request->has("compensation_type")) ? $request->get("compensation_type") : "";
        $post->full_name = $request->get("full_name");
        $post->service_description = $request->get("service_description");
        $post->website_address = $request->get("website_address");
        $post->phone = $request->get("phone");
        $post->business_category = $request->get("categories");
        $post->date_of_birth = $request->get("date_of_birth");
        $post->business_name = $request->get("business_name");
        $post->street_address = $request->get("street_address");
        $post->job_preference = $request->get("job_preference");
        $post->min_amount = $request->get("min_amount");
        $post->max_amount = $request->get("max_amount");
        $post->work_experience = $request->get("work_experience");
        $post->city = $request["state_area"];
        $post->state = $state;
        if (Auth::user()->role=="Admin" || Auth::user()->role=="Recruiter") {
            $post->guarantor_name = $request->get("guarantor_name");
            $post->guarantor_phone = $request->get("guarantor_phone");
            $post->guarantor_email = $request->get("guarantor_email");
            $post->guarantor_address = $request->get("guarantor_address");
        }
        if($request->hasFile('resumes')) {
            $post->resume = $resume["filePath"] ?? null;
        }
        if (Auth::user()->role=="Employer")
            $post->profile_image = $logo["filePath"] ?? null;

        $post->update();


        $artisan_skills =  $request->get("artisan_skills");
            if(!is_null($request->get("artisan_skills"))){
                $skills =  ArtisansAssignedSkills::where("user_id",  $request->get("id"))->get();

                foreach ($skills as $key => $value){
                    if(!in_array($value->skills, $artisan_skills))
                        ArtisansAssignedSkills::where("user_id",  $request->get("id"))->where("skills", $value->skills)->delete();
                }
                foreach ($artisan_skills as $key => $value) {
                    if (!ArtisansAssignedSkills::where("user_id", $request->get("id"))->where("skills", $value)->exists()) {
                        $artisan_skill = new ArtisansAssignedSkills();
                        $artisan_skill->user_id = $request->get("id");
                        $artisan_skill->skills = $value;
                        $artisan_skill->save();
                    }
                }
            }

        return back()->withInput()->with('response', "updated successfully");

    }


}
