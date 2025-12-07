<?php

namespace App\Http\Controllers\Employer;

use App\Helpers\CommonHelpers;
use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Mail\EmployerCreateJobNotification;
use App\Mail\NotifyAdminClientRegistration;
use App\Models\AgentJobs;
use App\Models\ArtisanAssignedSkills;
use App\Models\ArtisansAssignedSkills;
use App\Models\ArtisansAssignmentLogs;
use App\Models\ArtisanServices;
use App\Models\ArtisanSkill;
use App\Models\BusinessCategory;
use App\Models\Category;
use App\Models\ChatMessages;
use App\Models\ClientBankTransfers;
use App\Models\Countries;
use App\Models\CustomerRating;
use App\Models\EmployerJobs;
use App\Models\Experience;
use App\Models\Invoices;
use App\Models\JobApplications;
use App\Models\JobAssignedSkills;
use App\Models\JobMerging;
use App\Models\Location;
use App\Models\Payments;
use App\Models\SkillAssessment;
use App\Models\SkillAssessmentsMergings;
use App\Models\States;
use App\Models\Subscriptions;
use App\Models\User;
use App\Traits\Executable;
use Dotenv\Util\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;


class EmployerController extends Controller
{

    use Executable;

    public function rejectCandidateWithoutInterview(request $request)
    {

        $job_merging_identity = $request->get("jobMergingIdentity");
        $approved = 2;
        $job_merging = JobMerging::where("identity", $job_merging_identity)->firstOrFail();
        JobMerging::where("identity", $job_merging_identity)->update([ "interviewed" => 0, "approved" => $approved]);

        ArtisansAssignmentLogs::create([
            "artisan_id" => $job_merging->user_id,
            "job_id" => $job_merging->job_id,
            "employer_id" => $job_merging->employer_id,
            "recruiter_id" => 1,
            "job_merging_id" => $job_merging->id,
            "identity" =>  CommonHelpers::generateCramp("logs"),
            "approved" => $approved,
        ]);
        return redirect()->back()->with("response", "Review Sent Successfully");
    }
    public function postHireNow(Request $request)
    {

        $validated = $request->validate([
            "job_title" => "required|max:50",
            "email" => "required|email",
//            "commute_type" => "required",
            "job_description" => "required",
            "job_type" => "required",
            "categories" => "required",
            "skill_level" => "required",
            "academic_qualification" => "required",
            "no_of_hiree" => "required",
            "company_name" => "required",
            "compensation" => "required",
//            "min_salary" => "sometimes|string",
//            "max_salary" => "sometimes|string",
            "deadline" => "required",
            "country" => "required",
            "state" => "required",
            "area" => "required",
            "address" => "required",
            "currency" => "required",
            "accommodation_available" => "required",
//            "accommodation_for" => "required",
            "full_name" => "required",
            "phone" => "required",
        ]);

        $milliseconds = floor(microtime(true) * 1000);
        $identity = CommonHelpers::generateCramp("job");

        $state = States::where('id',$request->states)->value('name');
        $url = CommonHelpers::create_unique_slug($request->job_title,"employer_jobs","url");
        $job_title = $request->job_title;
        $category_name = BusinessCategory::where('id', $request->job_category)->value('title');
        $currency = $request->currency;



        try {

            DB::transaction(function () use ($request, $category_name, $state, $url, $currency, $job_title, $identity) {

                $user = "";
                if (!User::where("email", $request->get("email"))->exists()){
                    $user = new User();
                    $user->full_name = $request->full_name;
                    $user->email = $request->email;
                    $user->phone = $request->phone;
                    $user->role = "Employer";
                    $user->is_admin = 2;
                    $user->save();
                }else{
                    $user = User::where("email", $request->get("email"))->first();
                }

                $email = $request->email;

                $post_ = new EmployerJobs();
                $post_->user_id = $user->id ?? 152;
                $post_->job_title = $job_title;
                $post_->work_type = $request->work_type;
                $post_->job_status = "Recent";
                $post_->compensation_type = $request->compensation;
                $post_->url = $url;
                $post_->job_description = $request->job_description;
                $post_->firstname = $request->full_name; ;
                $post_->email = $email;
                $post_->phone =  $request->phone;
                $post_->industry = $request->company_name;
                $post_->position = $request->no_of_hiree;
                $post_->hire_type = $request->job_type;
                $post_->quantity = $request->no_of_hiree;
                $post_->business_category_name = $category_name;
                $post_->business_category_id = $request->categories;
                $post_->experience = $request->experience;
                $post_->level_of_education = $request->academic_qualification;
                $post_->it_skills = $request->skill_level;
                $post_->basic_salary =  $currency. "".number_format($request->min_salary)." - ". $currency ."".number_format($request->max_salary) ?? null;
                $post_->allowances = $request->allowances ?? null;
                $post_->state = $state;
                $post_->recruiter_id = 0;
                $post_->city = $request->area;
                $post_->status = 0;
                $post_->identity = $identity;
                $post_->application_deadline = $request->deadline;
                $post_->office_address = $request->address;
                $post_->payment_method = "None";
                $post_->accommodation_available = $request->accommodation_available;
                $post_->accommodation_for = $request->accommodation_for;
                $post_->posted_by_agent = 0;
                $post_->save();


                foreach (json_decode($request->get("skillsSelected")) as $key => $skill){
                    $job_assigned_skills = new JobAssignedSkills();
                    $job_assigned_skills->job_id = $post_->id;
                    $job_assigned_skills->skills = $skill;
                    $job_assigned_skills->save();
                }

                return true;
            });

        }catch (\Exception $exception){

            Log::info("info", ['message' => $exception->getMessage()]);
            return response()->json(["error" => $exception->getMessage()], 400);
        }


        $to_name = "Recruitment Teams";
        $to_email = "artisanogaltd@gmail.com";
        $details = [
            "job" => $job_title,
            "company_name" => $request->company_name,
            "phone" => $request->phone
        ];
//        Mail::to("artisanogaltd@gmail.com")->send(new EmployerCreateJobNotification($details));


        return response()->json(["message" => "Success"], 200);

    }


    public function hireNow()
    {
        /** SEO */
        $seo = CommonHelpers::seoTemplate("Contact Us");
        /** END OF SEO */
        $listed = [];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        $category = Category::orderBy("name", "asc")->get();
        $countries = Countries::orderBy("name", "asc")->get();
        $states = States::orderBy("name", "asc")->where("country_id", 161)->get();

        return view('home.hire-now', $listed)->with("states", $states)->with("category", $category)->with("countries", $countries);
    }
    public function showInvoice(Request $request, $id)
    {
        $paymentInvoice = Invoices::with(['payments','users'])->where("identity", $id)->firstOrFail();
        return view('employers.invoices', compact('paymentInvoice'));
    }
    public function submitBankTransfer(Request $request, Utils $utils)
    {
        $request->validate([
            "identity" => "required",
            "amount" => "required",
            "bank" => "required"
        ]);

        $amount = $request->get("amount");

        $utils->makePayment($request, "Bank Transfer", "Bank Transfer", $amount);
        return \redirect()->back()->with("response", "Your payment has been submit successfully. Wait for Admin approval");
    }
    public function payBalance($id, Request $request)
    {
        $invoices =  Invoices::where('identity', $id)->get();
       return view("employers.invoices", compact("id", "invoices"));
    }
    public function payBalance2($id, Request $request)
    {
        $status = $request->get("status");
        ClientBankTransfers::where("id", $id)->update(["payment_status" => $status]);
        if ($status == 2){
            return Redirect::back()->with(["response" => "Verification Completed."]);
        }else{
            $total = ClientBankTransfers::where("id", $id)->value("total");
            $initialPayment = ClientBankTransfers::where("id", $id)->value("amount");
            $balance = $total - $initialPayment;
            ClientBankTransfers::where("id", $id)->update(["balance" => $balance]);

            return Redirect::back()->with(["response" => "Message sent to admin. We will get back to you shortly."]);
        }

    }
    public function invoices()
    {
        $invoices = Invoices::where("user_id", Auth::user()->id)->orderBy("id", "DESC")->get();
        return view("employers.invoice")->with('invoices', $invoices);
    }
    public function profile($identity)
    {
        $user = User::where("identity", $identity)->get();
        $reviews = CustomerRating::where("user_id", $identity)->get();
        return view("employers.view_profile", compact("user", "reviews"));
    }
    public function rejectCandidate(Request $request, Utils $utils)
    {

        $request->validate([
            "job_merging_identity" => "required",
            "remark" => "required",
             'rejectTechnical' => 'sometimes',
        ],[
            "rejectTechnical.required" => "Select technical skills to rate this candidate",
            "remark.required" => "Review is required",
        ]);

        $job_identity =  $request->get("job_merging_identity");
         $job_id = JobMerging::where("identity", $job_identity)->value("job_id");
         $user_id = JobMerging::where("identity", $job_identity)->value("user_id");
         $user_identity = User::where("id", $user_id)->value("identity");
         $employer_id = JobMerging::where("identity", $job_identity)->value("employer_id");

        if (!empty($request->get("remark"))){
//            if (!CustomerRating::where("email", Auth::user()->email)->exists()  && !CustomerRating::where("user_id", $user_identity)->exists()){
                $customerRating = new CustomerRating();
                $customerRating->fullname = Auth::user()->full_name;
                $customerRating->email = Auth::user()->email;
                $customerRating->review = $request->get("remark");
                $customerRating->user_id = $user_identity;
                $customerRating->save();
//            }
        }
        $rating = $request->get('ratting');
        if (Auth::user()->role == "Employer"){
            $skill_ids =  $request->get("skill_id");
            $rating = $request->get("ratting");

            if (!is_null($request->get('ratting')) && count($rating) > 0){
                foreach ($rating as $key => $rating) {
                    $utils->rateArtisan($user_id, $employer_id, $skill_ids[$key], $rating, $key, $skill_ids);
                }
            }
        }

        $company_name = User::where("id", $employer_id)->value("company_name");
        JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->update(["approved" => 2, "interviewed" => 1]);
        Experience::where("user_id", $user_id)->where("title", $company_name)->delete();
        $post = User::where("id", $user_id)->update(["availability" => "ACTIVELY SEARCHING"]);
        $job_merging_id = JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->value("id");


        ArtisansAssignmentLogs::create([
            "artisan_id" => $user_id,
            "job_id" => $job_id,
            "employer_id" => $employer_id,
            "recruiter_id" => 1,
            "job_merging_id" => $job_merging_id,
            "identity" =>  CommonHelpers::generateCramp("logs"),
            "approved" => 2,
            "interviewed" => 1,
        ]);
        return Redirect::back()->with("response", "Candidate Rejected...");
    }
    public function approveCandidate(Request $request, Utils $utils)
    {


        $request->validate([
            "job_merging_identity" => "required",
            "ratting" => "required",
            "ratting.*" => "required",
            'acceptTechnical' => 'required',
            'remark' => 'required'
        ],[
            "acceptTechnical.required" => "Select technical skills to rate this candidate",
            "ratting.required" => "Rate this candidate on different skills",
            "remark.required" => "Fill out the review"
        ]);


        $identity =  $request->get("job_merging_identity");
        $job_id = JobMerging::where("identity", $identity)->value("job_id");
         $user_id = JobMerging::where("identity", $identity)->value("user_id");
        $employer_id = JobMerging::where("identity", $identity)->value("employer_id");
        $user_identity = $request->get("acceptTechnical");

        if (!empty($request->get("remark"))){

            $exists = CustomerRating::where('user_id', $user_identity)
                        ->where('email', Auth::user()->email)
                        ->exists();

            if (!$exists) {
                $customerRating = new CustomerRating();
                $customerRating->fullname = Auth::user()->full_name;
                $customerRating->email = Auth::user()->email;
                $customerRating->review = $request->get("remark");
                $customerRating->user_id = $user_identity;
                $customerRating->save();
            }

        }

        $skill_ids =  $request->get("skill_id");
        $rating = $request->get("ratting");

        if (!is_null($request->get('ratting')) && count($request->get('ratting')) > 0){
            foreach ($request->get('ratting') as $key => $rating) {
                if($request->get("ratting")[$key] != "none"){
                    $utils->rateArtisan($user_id, $employer_id, $skill_ids[$key], $rating, $key, $skill_ids);
                }
            }
        }
        $employer_id = JobMerging::where("job_id", $job_id)->value("employer_id");
        $company_name = User::where("id", $employer_id)->value("company_name");
        $job_title = EmployerJobs::where("id", $job_id)->value("job_title");
        $hired_count = EmployerJobs::where("id", $job_id)->value("hired_count");
        $positions = EmployerJobs::where("id", $job_id)->value("position");
        $year = date("Y");
        $month = date("M");

        User::where("id", $user_id)->update(["availability" => "Hired"]);
        JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->update(["approved" => 5]);
//        EmployerJobs::where("id", $job_id)->update(["hired_count" => 1]);
        $post = User::where("id", $user_id)->update(["availability" => "Hired", "hired" => 1, "hired_date" => Carbon::now()]);
        $matchedJobs = JobMerging::where("job_id", $job_id)->get();

        $job_merging_id = JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->value("id");


        ArtisansAssignmentLogs::create([
            "artisan_id" => $user_id,
            "job_id" => $job_id,
            "employer_id" => $employer_id,
            "recruiter_id" => 1,
            "job_merging_id" => $job_merging_id,
            "identity" =>  CommonHelpers::generateCramp("logs"),
            "approved" => 5,
            "interviewed" => 1
        ]);
        Experience::create(["user_id" => $user_id, "title" => $company_name, "start_year" => $month . ', '. $year, "year_end" => 'present', "purpose" => $job_title]);
        return Redirect::back()->with("response", "Candidate Accepted...");
    }


    public function getUserTechSkills(Request $request)
    {
        $skills = "";
        $user_id = User::where("identity", $request->get("id"))->value("id");
        $artisanSkills =  ArtisansAssignedSkills::where("user_id", $user_id)->get(["id", "skills"]);

       foreach ($artisanSkills as $artisanSkill){
           $skills .= "<div class='my-3'>";
           $skills .= "<div>" . $artisanSkill->skills . "</div>";
           $skills .= '<input type="hidden" name="skills[]"   value='. $artisanSkill->id .'>';
           $skills .= '<input type="hidden" name="skill_id[]"   value='. $artisanSkill->id .'>';
           $skills .= "<select name='ratting[]' class='form-select'>";
           $skills .= "<option value='none'>Not Interviewed</option>";
           for ($i=1; $i<=10; $i++){
               $skills .= "<option value='$i' selected>" . $i . "</option>";
           }
           $skills .= "</select>";
           $skills .= "</div>";

       }

       return $skills;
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
        $jobs = EmployerJobs::where('user_id',Auth::user()->id )->count();
        $service = ArtisanServices::where('user_id', Auth::user()->id)->count();


        return view('employers.dashboard', compact('service','jobs','messages'));
    }

    public function getJobs(){
        $jobs = EmployerJobs::where('user_id',Auth::user()->id)->orderBy('id','DESC')->get();
        return view('employers.job',compact('jobs'));
    }

    public function getApplications($id){
          $service = JobMerging::leftJoin("users", "job_mergings.user_id", "=", "users.id")
              ->where("job_id", $id)->where("approved", ">", 0)
              ->where("approved", "!=", 2)
              ->where("approved", "!=", 6)
              ->select(
                 'users.identity as identity',
                 'users.full_name',
                 'users.phone',
                 'users.id',
                 'users.profile_image',
                 'users.identity as user_id',
                 'job_mergings.job_id',
                 'job_mergings.employer_id',
                 'job_mergings.identity as job_merging_identity',
                 'job_mergings.identity as job_merging_id',
                 'job_mergings.approved',

             )->get();;
        foreach ($service as $row){
            if (User::where('id',$row->user_id)->exists()){
                $user = User::where('id',$row->user_id)->get();
                $row["full_name"] = $user[0]["full_name"];
                $row["availability"] = $user[0]["availability"];
                $row["phone"] =$user[0]["phone"];
                $row["work_experience"] = $user[0]["work_experience"];
                $row["applicant_identity"] = $user[0]["identity"];
                $row["profile_image"] = $user[0]["profile_image"];;

            }
        }
        return view('employers.request', compact('service', 'id'));
    }

    public function separate_salary(){
        $jobs = EmployerJobs::all();
        foreach ($jobs as $key => $value){
            $content = explode("-", $value->basic_salary);
            $min_salary = str_replace('₦', '', $content[0]);
            $new_min_salary = (double) str_replace(",", "", $min_salary) . "<br />";
            $max_salary = str_replace('₦', '', $content[1]);
            $new_max_salary = (double) str_replace(",", "", $max_salary) . "<br />";
            EmployerJobs::where("id", $key +1)->update(["min_salary" => $new_min_salary, "max_salary" => $new_max_salary]);
        }
    }
    public function editJobs($id){
        $jobs = EmployerJobs::where('id',$id)->get();
        foreach ($jobs as $row){
            $row['state_id'] = States::where('name', $row->state)->value('id');
        }
        $foundSkills = [];
        $category_id = EmployerJobs::where('id', $id)->value('business_category_id');
        $artisanSkills = ArtisanSkill::where("id", $category_id)->get();
        $skills = JobAssignedSkills::where("job_id", $id)->get();
        foreach ($skills as $skill){
            array_push($foundSkills, $skill->skills);
        }
        $category =  Category::all();
        $states = States::all();
        $countries = Countries::all();
        return view('employers.job_edit',compact('jobs','category','states','countries','foundSkills', 'artisanSkills'));
    }



    public function getAddJobs(){

        $states = States::all();
        $category =  Category::all();
        $countries = Countries::all();
        $states         = States::where("country_id", 161)->get();
        $services = BusinessCategory::all();
        $subscriptions = Subscriptions::where("user_id", Auth::user()->id)->where("status", "!=", "COMPLETED")->get();
        $clientBankTransfers = ClientBankTransfers::where("user_id", Auth::user()->id)->where("status", "!=", "COMPLETED")->get();
        $listed = ['states' =>$states, 'countries' => $countries, 'services' => $services, 'subscriptions' => $subscriptions, 'clientBankTransfers' => $clientBankTransfers];
        return view('employers.new-job', compact('states','category', 'countries', 'subscriptions', 'clientBankTransfers'));
    }

    public function createJob(Request $request, Utils $utils){

        $request->validate([
            "job_title" => "required|max:50",
            "work_type" => "required",
            "compensation_type" => "required",
            "job_description" => "required",
            "company" => "required",
            "position" => "required|numeric",
            "job_type" => "required",
            "categories" => "required",
            "career_level" => "required",
            "itSkills" => "required",
            "state_area" => "required",
            "application_deadline" => "required",
            "office_address" => "required",
            "accommodation_available" => "required",
        ]);

        $milliseconds = floor(microtime(true) * 1000);
        $identity = CommonHelpers::generateCramp("job");

        $state = States::where('id',$request->states)->value('name');
        $url = CommonHelpers::create_unique_slug($request->job_title,"employer_jobs","url");
        $job_title = $request->job_title;
        $category_name = BusinessCategory::where('id', $request->job_category)->value('title');
        $currency = $request->currency;


        try {

            DB::transaction(function () use ($request, $category_name, $state, $url, $currency, $job_title, $identity) {
                $post_ = new EmployerJobs();
                $post_->user_id = Auth::user()->id;
                $post_->job_title = $job_title;
                $post_->work_type = $request->work_type;
                $post_->job_status = "Recent";
                $post_->compensation_type = $request->compensation_type;
                $post_->url = $url;
                $post_->job_description = $request->job_description;
                $post_->firstname = Auth::user()->full_name;
                $post_->email = Auth::user()->email;
                $post_->phone = Auth::user()->phone;
                $post_->industry = $request->company;
                $post_->position = $request->position;
                $post_->hire_type = $request->job_type;
                $post_->quantity = $request->quantity;
                $post_->business_category_name = $category_name;
                $post_->business_category_id = $request->categories;
                $post_->age_range = $request->age_range;
                $post_->gender = $request->gender;
                $post_->experience = $request->experience;
                $post_->level_of_education = $request->career_level;
                $post_->it_skills = $request->itSkills;
                $post_->basic_salary =  $currency. "".number_format($request->min_amount)." - ". $currency ."".number_format($request->max_amount) ?? null;
                $post_->allowances = $request->allowances ?? null;
                $post_->state = $state;
                $post_->city = $request->state_area;
                $post_->status = 0;
                $post_->identity = $identity;
                $post_->business_category_name =  $request->job_category;
                $post_->application_deadline = $request->application_deadline;
                $post_->office_address = $request->office_address;
                $post_->payment_method = "None";
                $post_->accommodation_available = $request->accommodation_available;
                $post_->accommodation_for = $request->accommodation_for;
                $post_->payment_id = 0;
                if (Auth::user()->role=="Agent")
                    $post_->posted_by_agent = 1;
                $post_->save();

                if(Auth::user()->role == "Agent"){
                    $agentJobs = new AgentJobs();
                    $agentJobs->agent_id = Auth::user()->id;
                    $agentJobs->job_id  = $post_->id;
                    $agentJobs->save();
                }

                foreach ($request->get("artisan_skills") as $key => $skill){

                    $job_assigned_skills = new JobAssignedSkills();
                    $job_assigned_skills->job_id = $post_->id;
                    $job_assigned_skills->skills = $skill;
                    $job_assigned_skills->save();

                }
                return true;
            });

        }catch (\Exception $exception){

            Log::info("info", ['message' => $exception->getMessage()]);
            return Redirect::back()->with("error", "Network Error. Please Try Again.");
        }


        $to_name = "Recruitment Teams";
        $to_email = "artisanogaltd@gmail.com";
        $details = [
            "job" => $job_title,
            "company_name" => Auth::user()->company_name,
            "phone" => Auth::user()->phone
        ];
            Mail::to("artisanogaltd@gmail.com")->send(new EmployerCreateJobNotification($details));
            return Redirect::to("employer/jobs")->with("response", "Job Created Successfully.");

    }



    public function EditJob(Request $request)
    {
        $request->validate([
            'job_title' => 'required',
            'job_description' => 'required',
            'job_type' => 'required',
            'itSkills' => 'required',
            'career_level' => 'required',
//            'min_amount' => 'required',
//            'max_amount' => 'required',
            'country' => 'required',
            'states' => 'required',
            'state_area' => 'required',
            'accommodation_available' => 'required',
            'accommodation_for' => 'sometimes',
            'application_deadline' => 'required',
            'compensation_type' => 'required',
            'company' => 'required',
            'gender' => 'required',
            'position' => 'required',
            'categories' => 'required',
            'id' => 'required',
            'artisan_skills' => 'required|array|min:1',
        ]);

         $id = $request->get("id");
         $business_category_name = Category::where("id", $request->get("categories"))->value('name');
        $state = States::where('id',$request->states)->value('name');


        try {

            DB::transaction(function () use ($request, $id, $business_category_name, $state) {
                $post_ = EmployerJobs::where("id", $id)->first();
                $post_->job_title = $request->job_title;
                $post_->job_description = $request->job_description;
                $post_->compensation_type = $request->compensation_type;
                $post_->industry = $request->company;
                $post_->position = $request->position;
                $post_->business_category_id = $request->categories;
                $post_->business_category_name = $business_category_name;
                $post_->hire_type = $request->job_type;
                $post_->quantity = $request->position;
                $post_->gender = $request->gender;
                $post_->level_of_education = $request->career_level;
                $post_->it_skills = $request->itSkills;
                $post_->basic_salary = $request->min_amount . " - " . $request->max_amount ?? null;
                $post_->state = $state;
                $post_->country = $request->get("country");
                $post_->city = $request->state_area;
                $post_->application_deadline = $request->application_deadline;
                $post_->accommodation_available = $request->accommodation_available;
                $post_->accommodation_for = $request->accommodation_for;
                $post_->update();

                foreach ($request->get("artisan_skills") as $key => $skill) {
                    if (!JobAssignedSkills::where("job_id", "!=", $request->id)->exists()) {
                        $job_assigned_skills = new JobAssignedSkills();
                        $job_assigned_skills->job_id = $post_->id;
                        $job_assigned_skills->skills = $skill;
                        $job_assigned_skills->save();
                    }

                }
                return true;
            });

        }catch (\Exception $exception){
            Log::info("info", ['message' => $exception->getMessage()]);
            return Redirect::back()->with("error", "Network Error. Please Try Again.");
        }
        return back()->withInput()->with('response', 'Job Updated Successfully');
    }


    public function getProfile(){
        $states = States::all();
        return view('employers.profile', compact('states'));
    }

    public function getMessages(){

        $candidates = JobMerging::where('employer_id',Auth::user()->id)->groupBy("user_id")->get();

        foreach ($candidates as $row){
                $row["title"] = "Welcome";
                $user = User::where('id',$row->user_id)->get();
                if (count($user) > 0){
                    if (!empty($user[0]["full_name"])){
                        $row["id"] = $user[0]["id"];
                        $row["full_name"] = $user[0]["full_name"];
                        $row["full_name"] = $user[0]["full_name"];
                        $row["skills"] = $user[0]["skills"];
                        $row["location_address"] =$user[0]["state"].', '.$user[0]["city"];
                        $row["skillLevel"] = $user[0]["business_category"];
                        $row["profile_image"] = $user[0]["profile_image"];
                        $row["identity"] = $user[0]["identity"];
                    }

                }

        }


        $messages_2 = ChatMessages::where('sender_id',Auth::user()->id)->where('receiver_id', 1)->get();
        foreach ($messages_2 as $row){
            $user = User::where('id',1)->get();
            $row["full_name"] = $user[0]["full_name"];
            $row["location_address"] =$user[0]["state"].', '.$user[0]["city"];
            $row["profile_image"] = $user[0]["profile_image"];
            $row["identity"] = $user[0]["identity"];
        }

        return view('shared.messaging.message', compact('candidates','messages_2'));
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



        return view('shared.messaging.messages_view', compact('message_views','receiver_id','message_id','user_mate','chat_mate'));
    }

    public function  allApplicant(){
        $service = JobApplications::where('employer_id',Auth::user()->id)->get();
        foreach ($service as $row){
            $user = User::where('email', $row->email)->get();
            $row["full_name"] = $row->full_name;
            $row["skills"] = $row->skills;
            $row["location_address"] = $user[0]["street_address"]. ', '.$user[0]["city"].' ,'.$user[0]["state"] ?? $row->location_address;
            $row["skillLevel"] = $row->skillLevel;
            $row["profile_image"] = $user[0]["profile_image"] ?? null;
            $row["identity"] = $user[0]["identity"] ?? null;
        }
        return view('employers.all_applicant', compact('service'));
    }
    public function getRequests(){

         $service = JobMerging::leftJoin('users', 'users.id', '=', 'job_mergings.employer_id')
                    ->where('employer_id',Auth::user()->id)->where("job_mergings.approved", ">", 0)
                    ->where("job_mergings.approved", "!=", 2)
                    ->where("job_mergings.approved", "!=", 6)
                    ->select([
                        "job_mergings.user_id",
                        "job_mergings.job_id",
                        "job_mergings.employer_id",
                        "job_mergings.status",
                        "job_mergings.approved",
                        "job_mergings.identity as job_merging_identity"
                    ])
                    ->get();

        foreach ($service as $row){
            $user = User::where('id',$row->user_id)->get();
            if(count($user) > 0){
                $row["full_name"] = $user[0]["full_name"];
                $row["availability"] = $user[0]["availability"];
                $row["phone"] =$user[0]["phone"];
                $row["work_experience"] = $user[0]["work_experience"];
                $row["identity"] = $user[0]["identity"];
                $row["application_identity"] = $user[0]["identity"];
                $row["profile_image"] = $user[0]["profile_image"];;
            }
        }

        return view('employers.request', compact('service'));
    }


    public function getChangePassword(){
        return view('employers.change-password');
    }

    public function getProfilePhoto(){
        return view('employers.add_dp');
    }

    public function getLogOut(){
        Auth::logout();
        return redirect()->route('index.home');
    }
}
