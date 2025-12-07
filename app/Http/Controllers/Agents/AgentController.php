<?php

namespace App\Http\Controllers\Agents;

use App\Helpers\CommonHelpers;
use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Mail\VerificationEmail;
use App\Models\AgentCandidates;
use App\Models\AgentIdentification;
use App\Models\AgentLinks;
use App\Models\BusinessCategory;
use App\Models\Category;
use App\Models\ClientBankTransfers;
use App\Models\Countries;
use App\Models\EmployerJobs;
use App\Models\States;
use App\Models\Subscriptions;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class AgentController extends Controller
{

    public function candidateJobStatus()
    {
        return view("admin.candidate_job_status");
    }
    public function saveProfile(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'email' => 'required',
            'business_name' => 'required',
            'phone' => 'required'
        ]);


        $user = User::find(Auth::id());
        $user->full_name = $request->input('full_name');
        $user->email = $request->input('email');
        $user->company_name = $request->input('business_name');
        $user->phone = $request->input('phone');
        $user->update();

        return Redirect::back()->with('response', 'Profile updated successfully.');
    }
    public function profile()
    {
        $states = States::all();
        return view('agents.profile', compact('states'));
    }

    public function viewCandidate(Request $request, Utils $utils)
    {
        $identity = $request->get("identity");

         $user_id = User::where("identity", $identity)->first()->id;
        $jobs = $utils->getJobForUser($user_id);
        return view('users.job',compact('jobs'));
    }

    public function candidates()
    {
        $candidates = AgentCandidates::with(['users'])->where("agent_id", Auth::user()->id)->get();
        return view('agents.candidates', compact('candidates'));
    }

    public function newJob(Request $request)
    {
        $identity = $request->get('identity');
        Session::start();
        Session::put("agentIdentity", $identity);
        $states = States::all();
        $category =  Category::all();
        $countries = Countries::all();
        $states         = States::all();
        $services = BusinessCategory::all();
        $subscriptions = Subscriptions::where("user_id", Auth::user()->id)->where("status", "!=", "COMPLETED")->get();
        $clientBankTransfers = ClientBankTransfers::where("user_id", Auth::user()->id)->where("status", "!=", "COMPLETED")->get();

        $listed = ['states' =>$states, 'countries' => $countries, 'services' => $services, 'subscriptions' => $subscriptions, 'clientBankTransfers' => $clientBankTransfers];
        return view('agents.newJob', compact('states','category', 'countries', 'subscriptions', 'clientBankTransfers'));

    }
    public function jobs()
    {
        $jobs = EmployerJobs::where('user_id',Auth::user()->id)->orderBy('id','DESC')->get();
        return view('agents.jobs',compact('jobs'));
    }

    public function dashboard()
    {

        $code = AgentLinks::where("agent_id", Auth::user()->id)->value("agent_code");
        $jobPosted = EmployerJobs::where("user_id", Auth::user()->id)->count();
        $recentJobPosted = EmployerJobs::where("user_id", Auth::user()->id)->limit(3)->get();
        $todayTobPosted = EmployerJobs::where("user_id", Auth::user()->id)->whereDate("created_at", today())->count();
        $candidateRegistered = AgentCandidates::where("agent_id", Auth::user()->id)->count();
        $recentCandidateRegistered = AgentCandidates::where("agent_id", Auth::user()->id)->with(['users'])->orderBy("id", "desc")->limit(3)->get();
        $todayCandidateRegistered = AgentCandidates::where("agent_id", Auth::user()->id)->whereDate("created_at", today())->count();

        $hostname = $_SERVER['HTTP_HOST'];
        return view('agents.dashboard', compact('code', 'recentJobPosted', 'recentCandidateRegistered','hostname', 'jobPosted', 'todayTobPosted', 'candidateRegistered', 'todayCandidateRegistered'));
    }
    public function verifyAgent()
    {
        /** SEO */
        $seo = CommonHelpers::seoTemplate("Verify Agent");
        /** END OF SEO */

        $states = States::all();
        $category =  BusinessCategory::all();

        $listed = [];

        if (App::environment('production')) {

            $listed = array_merge($listed,$seo);
        }
        return view('agents.verifyAgent', $listed);
    }

    public function verifyAgentAndRedirect(Request $request)
    {
        $request->validate([
            'code' => 'required:min:6'
        ]);
        Session::start();

        $email = Session::get('email');
        $code = $request->get('code');

        if(User::where("email", $email)->where("verify_code", $code)->exists()) {
            User::where("email", $email)->update(["is_verified" => 1]);
            return Redirect::to("account/login")->with("response", "You have  registered successfully. Your account will be verified within 24 hours.");
        }
        return Redirect::back()->with("error", "Verification code is invalid.");
    }

    public function saveSignUp(Request $request, Utils $utils)
    {

        $request->validate([
            'full_name' => 'required',
            'phone' => 'required|string|unique:users',
//            'business_name' => 'required',
//            'passport' => 'required|mimes:png,jpg|max:10240', // 10 MB = 10240 KB
            'identification' => 'required|mimes:png,jpg|max:10240', // 10 MB = 10240 KB
            'password' => 'required|string|min:6|confirmed',
            'email' => 'required|email|unique:users',
        ]);

        Session::start();
        Session::put("email", $request->get('email'));
        $email = $request->get('email');

        $passport = "";
        $identification = "";

        $utils = new Utils();
        if($request->hasFile('passport')){
            $passport = $utils->UploadFile($request->file("passport"), "agent_passports");
        }
        if($request->hasFile('identification')){
            $identification = $utils->UploadFile($request->file("identification"), "agent_ids");
        }

        try {
            if ($passport && $identification) {
                $vCode = $utils->generateInvoiceNumber(6);
                DB::transaction(function () use ($request, $utils, $email, $passport, $identification, $vCode) {

                    $post = new  User();
                    $post->role = "Agent";
                    $post->full_name = $request['full_name'];;
                    $post->password = Hash::make($request['password']);
                    $post->phone = $request['phone'];
                    $post->email = $email;
                    $post->profile_image = $passport["filePath"];
                    $post->identity = CommonHelpers::generateCramp("user");
                    $post->status = 0;
                    $post->is_verified = 0;
                    $post->is_admin = 5;
                    $post->verify_code = $vCode;
                    $post->company_name = $request['business_name'];
                    $post->save();

                    $code =  $utils->generateUniqueCode(10);

                    $path =  $identification["filePath"];
                    $identification = new AgentIdentification();
                    $identification->agent_id  = $post->id;
                    $identification->identification = $path;
                    $identification->save();


                    if (!empty($code) && !AgentLinks::where("agent_code",  $code)->exists()) {
                        $agent = new AgentLinks();
                        $agent->partnership = $request['partnership'];
                        $agent->agent_id = $post->id;
                        $agent->agent_code = $code ? $code :  $utils->generateInvoiceNumber(10);;
                        $agent->save();
                    }

                    $mailData = [
                        "code" => $vCode,
                    ];
                    Mail::to($email)->send(new VerificationEmail($mailData));
                    return true;
                });
                return redirect()->route("agents.verify");
            }
        }catch (\Exception $exception){
            Log::info("Error: ". $exception->getMessage());
//            return $exception->getMessage();
            return Redirect::back()->with("error", "Network Error. Please Try again.");
        }

    }
    public function signup(Request $request)
    {
        /** SEO */
        $seo = CommonHelpers::seoTemplate("Employer form");
        /** END OF SEO */

        $states = States::all();
        $category =  BusinessCategory::all();

        $listed = [];

        if (App::environment('production')) {

            $listed = array_merge($listed,$seo);
        }
        return view("agents.signup", $listed);
    }
}
