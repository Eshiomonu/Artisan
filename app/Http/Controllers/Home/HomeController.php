<?php

namespace App\Http\Controllers\Home;

use App\Http\Requests\ChatRequest;
use App\Http\Resources\ChatParticipant;
use App\Http\Resources\ChatResource;
use App\Mail\Mobile\VerificationEmail;
use App\Models\HireMe;
use App\Models\Mobile\Chat;
use App\Models\Mobile\ChatParticipants;
use App\Models\User;
use App\Helpers\Utils;
use App\Models\Cities;
use App\Models\Locals;
use App\Models\States;
use App\Models\Survey;
use http\Env\Response;
use App\Models\Category;
use App\Models\Invoices;
use App\Models\Payments;
use App\Models\Visitors;
use App\Models\ContactUs;
use App\Models\Countries;
use App\Models\Education;
use App\Helpers\Constants;
use App\Models\AgentLinks;
use App\Models\Experience;
use App\Models\JobMerging;
use App\Models\WorkPhotos;
use App\Traits\Executable;
use App\Models\NaijaStates;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use App\Mail\JobMergingMail;
use App\Models\ArtisanSkill;
use App\Models\EmployerJobs;
use Illuminate\Http\Request;
use App\Models\ReferralCodes;
use App\Models\Subscriptions;
use Flutterwave\Transactions;
use App\Helpers\CommonHelpers;
use App\Models\ArtisanGallery;
use App\Models\CustomerRating;
use Illuminate\Support\Carbon;
use App\Models\AgentCandidates;
use App\Models\ArtisanServices;
use App\Models\JobApplications;
use App\Models\SkillAssessment;
use PhpParser\Node\Expr\Array_;
use App\Models\BusinessCategory;
use App\Models\ClientNewRequest;
use App\Mail\WelcomeToArtisanOga;
use App\Models\JobAssignedSkills;
use App\Models\SubscriptionPlans;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use App\Models\ClientBankTransfers;
use App\Models\FlutterwaveResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Models\ArtisanAssignedSkills;
use App\Models\AwardsAndCertificates;
use Illuminate\Http\RedirectResponse;
use App\Models\AccountDeletionRequest;
use App\Models\ArtisansAssignedSkills;
use App\Models\ArtisansAssignmentLogs;
use App\Models\SkillAccessmentAverage;
use App\Models\SkillAssessmentAverage;
use App\Models\SkillAssessmentMerging;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use App\Models\SkillAssessmentsMergings;
use App\Mail\ArtisanJobApplyNotification;
use App\Models\SkillAssessmentForArtisan;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\ValidateClientRequest;
use Illuminate\Database\Eloquent\Collection;
use App\Models\ArtisanSkillAssessmentMerging;
use Symfony\Component\HttpFoundation\IpUtils;
use Illuminate\Contracts\Foundation\Application;

class HomeController extends Controller
{
    use Executable;

    public function chatParticipants(Request $request, $user_id)
    {
        $user_id = User::where("identity", $user_id)->first()->id;
        $isPrivate = 1;
        $user_participant = Chat::where('is_private', $isPrivate)
                            ->hasParticipant($user_id)
                            ->with('lastMessage.user', 'participants.user')
                               ->withCount([
                                   'messages as unread_count' => function ($query) use ($user_id) {
                                       $query->where('user_id', "!=", $user_id)
                                           ->where('status', '!=', 'Seen');
                                   }
                               ])
                             ->latest('updated_at')
                             ->get();
         $user_participants = ChatParticipant::collection($user_participant);
        return view("chat_participants")->with("user_participants", $user_participants);
    }
    public function login()
    {
        return view("chat_login");
    }
    public function chat($identity)
    {
        $chatIdentity = $identity;
        return view("chats_index", compact("chatIdentity"));
    }
    public function submitVerificationCode(Request $request)
    {
        $request->validate([
            "email" => "required|email",
            "code" => "required|integer"
        ]);
        $email = $request->get("email");
        $code = $request->get("code");

        if (!User::where("email", $email)->exists())
            return \response()->json(["msg" => "Email Not Found"]);

        if (User::where("verify_code", $code)->exists()){
            User::where("email", $email)->update(["is_verified" => 1]);
            return redirect()->route('login.log')
                ->with('response', 'Email Validation Successful, Kindly login');
        }else{
            return \redirect()->back()->with("responseCode", "Code Does not Exist");
        }
    }
    public function verifyCode()
    {

        $location = geoip()->getLocation();
        $seo = CommonHelpers::seoTemplate("home");

        $listed = [];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return \view("home.verification", $listed);
    }
    public function jobServicePolicy()
    {

        $location = geoip()->getLocation();
        $seo = CommonHelpers::seoTemplate("home");

        $listed = [];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
       return \view("employers.service-policy", $listed);
    }



    /**
     * @return Application|Factory|View
     */
    public function partnership()
    {

        /** SEO */
        $seo = CommonHelpers::seoTemplate("home");
        /** END OF SEO */
        $listed = [];

        if (App::environment('production')) {
            $listed = $seo;
        }

        return view('home.partnership', $listed);
    }

    /**
     * @return Application|Factory|View
     */


    public function requestSave(Request $request)
    {
        $request->validate([
            "candidate_name" => "required",
            "candidate_phone" => "required",
            "full_name" => "required",
            "phone" => "required",
            "identity" => "required",
            "email" => "required"
            ]);

        try {

            $identity =  $request->get("identity");
            $user = User::where("identity", $identity)->firstOrFail();
            // Your DB operations here
            DB::transaction(function () use ($request, $user) {
                $hire_me = new HireMe();
                $hire_me->candiate_id = $user->id;
                $hire_me->candidate_phone = $request->get("candidate_phone");
                $hire_me->client_name = $request->get("full_name");
                $hire_me->client_phone = $request->get("phone");
                $hire_me->client_email = $request->get("email");
                $hire_me->save();

                return true;
            });

            return Redirect::back()->with("response", "Request submitted successfully. Our Client service officer will contact you as soon as possible.");

        } catch (\Exception $e) {
          Log::info("msg", ["info" => $e->getMessage()]);
          return  $e->getMessage();
        }


    }
    public function requestMe(Request $request)
    {
        $name = $request->get("name");
        $phone = $request->get("phone");
        $identity = $request->get("identity");
        $user = User::where("identity", $identity)->firstOrFail();

        /** SEO */
        $seo = CommonHelpers::seoTemplate("home");
        /** END OF SEO */

        $listed = ['name' => $name, "phone" => $phone, "identity" => $identity];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view("home.request-me",$listed);
    }


    public function deleteAccountRequest()
    {
        return view("home.deleteAccountRequest");
    }
    public function saveDeleteRequest(Request $request)
    {

       $request->validate([
           "first_name" => "required",
           "last_name" => "required",
           "email" => "required",
           "phone" => "required",
           "description" => "required",
       ]);

        $accountCreationRequest = new AccountDeletionRequest();
        $accountCreationRequest->first_name = $request->get("first_name");
        $accountCreationRequest->last_name = $request->get("last_name");
        $accountCreationRequest->email = $request->get("email");
        $accountCreationRequest->phone = $request->get("phone");
        $accountCreationRequest->save();

        return Redirect::back()->with('response', 'Your Message has been received. We will get back to you soon.');
    }
    public function requestAccountDelete()
    {

        $seo = CommonHelpers::seoTemplate("", "Account Deletion");
        /** END OF SEO */
        $listed = [];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return \view("home.account_deletion", $listed);


    }
    public function workAbroad()
    {
        $seo = CommonHelpers::seoTemplate("home");
        $listed = [];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.workAbroad", $listed);
    }
    public function saveSurvey(Request $request)
    {
        $request->validate([
            "satisfied_with_customer" => "required",
            "satisfied_with_delivery" => "required",
            "accuracy_with_delivery" => "required",
            "status_of_delivery" => "required",
            "satisfied_with_candidate" => "required",
            "resume_and_skills" => "required",
            "recommend_services" => "required",
        ]);
        if(isset(Auth::user()->id)){
            if(Auth::user()->role !== "Employer") return Redirect::back()->with("error", "Login as employer");
            $request->request->add(["user_id" => Auth::user()->id]);
            Survey::create($request->all());
            return Redirect::to("/employer/jobs")->with("response", "Survey submitted successfully...");
        }
        return Redirect::back()->with("error", "Login to continue");
    }
    public function getSurveyForm()
    {
        return view("home.survey_form");
    }

    public function generateInvoice(Utils $utils, Request $request)
    {

        $request->validate([
            'amount' => 'required',
            'balance' => 'required',
            'currency' => 'required'
        ]);

        $jobId = Session::get("jobId");
        $jobs =  EmployerJobs::where('identity', '=', $jobId)->firstOrFail();

        $percentage = $request->get("percentage");
        $package = $request->get("package");
        $amount = $request->get("amount");
        $balance = $request->get("balance");
        $vat = Constants::$VAT;
        $total = (double) $amount  + $balance + $vat;
        $invoice = $this->addPaymentAndInvoice($request, 0, $package, $utils, $jobs, $percentage, $amount, $vat, $total, $balance);

//
//        if ($request->get("percentage") == 100){
//
//            $vat = Constants::$VAT;
//            $total = (double) $amount  + $balance + $vat;
//            $balance = 0;
//
//        }else if ($request->get("percentage") == 75){
//
//            $vat = Constants::$VAT;
//            $total = $amount + $balance ;
//            $invoice = $this->addPaymentAndInvoice($request, 0, $package, $utils, $jobs, $percentage, $amount, $vat, $total, $balance);
//
//        }
//
//        $jobs->payment_id =  $invoice["payment_id"];
//        $jobs->save();
//
//        EmployerJobs::where("identity", $jobId)->update([
//            "payment_id" => $invoice["payment_id"],
//            "invoice_id" => $invoice["invoice_id"],
//        ]);
//        $paymentInvoice = Invoices::with(['payments','users'])->where("id", $invoice["invoice_id"])->firstOrFail();

        return redirect()->route("employers.showInvoice", ["id" => $invoice["identity"]]);

    }

    public function calculateTotal($amount, $balance, $vat)
    {

        return  (double) ( ($amount  + $balance) * $vat) + $amount  + $balance;

    }
    public function addPaymentAndInvoice($request, $status, $package, $utils, $jobs,  $percentage, $amount, $vat, $total, $balance)
    {

        $identity =  CommonHelpers::generateCramp("user");
        $invoice_number = $utils->generateInvoiceNumber(6);
        $invoice = new Invoices();
        $invoice->invoice_number = $invoice_number ;
        $invoice->user_id =  Auth::user()->id;
        $invoice->amount =   $amount;
        $invoice->vat = $vat;
        $invoice->total =  $total;
        $invoice->employer_id = $jobs->user_id;
        $invoice->identity = $identity;
        $invoice->package =   $package;
        $invoice->job_id =   $jobs->id;
        $invoice->balance =  $balance;
        $invoice->percentage =  $percentage;
        $invoice->paid =  0;
        $invoice->status =  $status;
        $invoice->save();

        return [
            "identity" => $identity,
            "invoice_id" => $invoice->id
        ] ;
    }

    public function bankTransferPayment(Request $request)
    {
        $request->validate([
            'depositor_name' => 'required',
            'type_of_payment' => 'required',
            'amount' => 'required',
            'balance' => 'required',
            'location' => 'required',
            'bank' => 'required',
            'currency' => 'required'
        ]);

        $jobId = Session::get("jobId");

        $client_transfer = new ClientBankTransfers();
        $client_transfer->currency = $request->get("currency");
        $client_transfer->no_of_candidate = $request->get("no_of_candidate");
        $client_transfer->payment_method = $request->get("type_of_payment") ;
        $client_transfer->bank = $request->get("bank");
        $client_transfer->phone = $request->get("phone");
        $client_transfer->package = $request->get("package");
        $client_transfer->depositor_name = $request->get("depositor_name");
        $client_transfer->type_of_payment = $request->get("type_of_payment");
        $client_transfer->amount = $request->get("amount");
        $client_transfer->balance = $request->get("balance");
        $client_transfer->percentage = $request->get("percentage");
        $client_transfer->total = $request->get("amount") + $request->get("balance");
        $client_transfer->location = $request->get("location");
        $client_transfer->teller = $request->get("teller");
        $client_transfer->purchase_date = \Carbon\Carbon::today();
        $client_transfer->phone = Auth::user()->phone;
        $client_transfer->email = Auth::user()->email;
        $client_transfer->user_id = Auth::user()->id;
        $client_transfer->trx_id = \Illuminate\Support\Str::random(20);
        $client_transfer->save();

        $jobs =  EmployerJobs::findOrFail($jobId);
        $jobs->payment_id = $client_transfer->id;
        $jobs->save();

        Session::forget("jobId");
        return Redirect::to("employer/jobs")->with("response", "Payment notification sent. We will confirm and get back to you shortly.");
    }

    public function bankTransfer(Request $request)
    {

        $location = geoip()->getLocation();
        $seo = CommonHelpers::seoTemplate("home");

        $listed = [];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view("home.bank_transfer", $listed)->with("location", $location);
    }

    public function freePlanCompleted()
    {
        $seo = CommonHelpers::seoTemplate("home");
        $listed = [];
        if (App::environment('production')) {
            $listed = $seo;
        }
        $states = NaijaStates::all();
        return view("home.free_plan_completed", $listed);
    }
    public function freePlanPayment(Request $request)
    {
        $request->validate([
            "name" => "required",
            "phone" => "required",
            "email" => "email"
        ]);
        $package = $request->get("package");
        $expectedAmount = $request->get("expectedAmount");
        $name = $request->get("name");
        $phone = Auth::user()->phone;
        $email = Auth::user()->email;
        $transactionId = $request->get("trx_ref");
        $current_date = $date = date('Y-m-d h:m:s');
        $no_of_candidates = $request->get("no_of_candidates");

//        $subscription =  Subscriptions::create([
//            'user_id' => Auth::user()->id,
//            'package' => $package,
//            'cost' => $expectedAmount,
//            'payment_method' => 'card',
//            'purchase_date' => $current_date,
//            'name' => $name,
//            'phone' => $phone,
//            'email' => $email,
//            'no_of_candidates' => $no_of_candidates,
//            'trx_ref' => $transactionId
//        ]);
        $clientTransfer =  ClientBankTransfers::create([
            'user_id' => Auth::user()->id,
            'package' => $package,
            'amount' => $expectedAmount,
            'payment_method' => 'card',
            'purchase_date' => $current_date,
            'depositor_name' => $name,
            'phone' => $phone,
            'email' => $email,
            'no_of_candidate' => $no_of_candidates,
            'trx_id' => $transactionId
        ]);
        $clientTransfer_id = $clientTransfer->id;


//        Cookie::queue('package', $package);
//        Cookie::queue('currency', 'N');
//        Cookie::queue('amount', $expectedAmount);
//        Cookie::queue('type_of_payment', 'card');
//        Cookie::queue('depositor_name', $name);
//        Cookie::queue("no_of_candidate",  $no_of_candidates);
//        Cookie::queue("payment_type",  "card");
//        Cookie::queue("package",  $package);
        return Redirect::to("/employer/jobs/request");

    }
    public function getFreePlan($id)
    {
        $seo = CommonHelpers::seoTemplate("home");
        $listed = [];
        if (App::environment('production')) {
            $listed = $seo;
        }
        $states = NaijaStates::all();
        return \view("home.free_plan_page", $listed)->with("id", $id)->with("amount", $_GET["amount"])->with("plan", $_GET["plan"])->with("package", $_GET["package"]);
    }
    public function verifyPayment(Request $request, Utils $utils)
    {

        $transactionId = $request->get("trx_id");
        $identity = $request->get("identity");
        $curl = curl_init();
        $public_key =  env('FLUTTERWAVE_SECRET_KEY');
        $url = "https://api.flutterwave.com/v3/transactions/verify_by_reference?tx_ref=$transactionId";
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url , //don't change this
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                "Authorization: Bearer $public_key",
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $res = json_decode($response);
        $current_date = $date = date('Y-m-d h:m:s');
        if ($res->status == "success"){
            $payment_id =  $utils->makePayment($request, "card", "card", $res->data->amount);
            $invoice_id = Invoices::where("identity", $identity)->first()->id;
            $flw_response = new FlutterwaveResponse();
            $flw_response->status = $res->status;
            $flw_response->invoice_id = $invoice_id;
            $flw_response->payment_id = $payment_id;
            $flw_response->tx_ref = $res->data->tx_ref;
            $flw_response->flw_ref = $res->data->flw_ref;
            $flw_response->device_fingerprint = $res->data->device_fingerprint;
            $flw_response->amount = $res->data->amount;
            $flw_response->currency = $res->data->currency;
            $flw_response->charged_amount = $res->data->charged_amount;
            $flw_response->app_fee = $res->data->app_fee;
            $flw_response->payment_type = $res->data->payment_type;
            $flw_response->auth_model = $res->data->auth_model;
            $flw_response->merchant_fee = $res->data->merchant_fee;
            $flw_response->processor_response = $res->data->processor_response;
            $flw_response->transaction_created_at = $res->data->created_at;
            $flw_response->card_first_6digits = $res->data->card->first_6digits;
            $flw_response->card_last_4digits = $res->data->card->last_4digits;
            $flw_response->card_type = $res->data->card->type;
            $flw_response->card_issuer = $res->data->card->issuer;
            $flw_response->account_id = $res->data->account_id;
            $flw_response->customer_id = $res->data->customer->id;
            $flw_response->customer_phone = Auth::user()->phone;
            $flw_response->customer_name = $res->data->customer->name;
            $flw_response->save();
        }


    }

    public function getPayPage($id)
    {
        $location = geoip()->getLocation();
        $seo = CommonHelpers::seoTemplate("home");

        $listed = [];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return \view("home.payPage", $listed)->with("location", $location)->with("id", $id)->with("amount", $_GET["amount"])->with("plan", $_GET["plan"])->with("package", $_GET["package"]);
    }
    public function getArtisanSkills($id, Utils $utils)
    {
        return $utils->artisanSkills($id);
    }

    public function generateKey(){
        $cats = Category::all();
        foreach ($cats as $key => $value){
            echo $value->name. "<br />";
            $dat = strtolower(str_replace(" ", "-", $value->name));
            Category::where("id", $key + 1)->update(['cat_key' => Str::random(10), 'link' => $dat]);
        }

    }
    public function getIndex() {

        $seo = CommonHelpers::seoTemplate("home");
        $employers_job = EmployerJobs::orderBy('id','DESC')->where('featured', 1)->where('status', 1)->take(6)->get();
        if (count($employers_job) == 0)
            $employers_job = EmployerJobs::orderBy('id','DESC')->where('status', 1)->take(6)->get();

//        foreach ($employers_job as $row){
//            $row["application_deadlines"] = Carbon::now()->diff( Carbon::parse($row->application_deadline))->days;
//        }
        $artisan_services = DB::table('users')->where('featured', 1)->where('status',1)->where('role','Artisan')
            ->select('*')->take(6)->orderBy('updated_at','DESC')
            ->get();
        $hired_artisans = DB::table('users')->where('hired', 1)->where("availability", "Hired")->where('status',1)->where('role','Artisan')
            ->select('*')->take(4)->orderBy('updated_at','DESC')
            ->get();

        if (count($artisan_services) == 0)
            $artisan_services = DB::table('users')->where('status',1)->where('role','Artisan')
                ->select('*')->take(6)->orderBy('id','DESC')
                ->get();

        foreach ($artisan_services as $row){
            $row->cost = ArtisanServices::where('user_id', $row->id)->take(1)->value('cost');
            $row->title = ArtisanServices::where('user_id', $row->id)->take(1)->value('title');
            $row->rating = number_format(CommonHelpers::rating($row->identity), 1, '.', '');
        }
        $state_area = States::all();
        $category = BusinessCategory::all();
        $index_cat = Category::all();

//        $index_cat = self::StaticCategory();
        $listed = [
            'employers_job' => $employers_job,
            'artisan_services' => $artisan_services,
            'hired_artisans' => $hired_artisans,
            'state_area' =>$state_area,
            'category'=> $category,
            'index_cat'=>$index_cat
        ];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return view('home.index', $listed);
    }

    public function saveRequest(ValidateClientRequest $request){
        $utils = new Utils();
        $accommodation = "";
        $utils = new Utils();
//            $workspace = $utils->UploadFile($request->file("workspace_picture"), "workspace");
        if ($request->hasFile('accommodation_picture')) {
            $accommodation = $utils->UploadFile($request->file("accommodation_picture"), "accommodation");
        }
        $email = "allrequests@artisanoga.com";
        $seo = CommonHelpers::seoTemplate("home");
        $listed = [];
        if (App::environment('production')) {
            $listed = $seo;
        }
        $clientNewRequest = new ClientNewRequest();
        $clientNewRequest->business_name = $request->get("business_name");
        $clientNewRequest->email = $request->get("email");
        $clientNewRequest->monthly_renumeration_budget = $request->get("monthly_renumeration_budget");
        $clientNewRequest->renumeration_type = $request->get("renumeration_type");
        $clientNewRequest->phone_no = $request->get("phone_no");
        $clientNewRequest->no_of_staff = $request->get("no_of_staff");
        $clientNewRequest->years_of_experience = $request->get("years_of_experience");
        $clientNewRequest->working_days = $request->get("working_days");
        $clientNewRequest->states = $request->get("state");
        $clientNewRequest->business_address = $request->get("business_address");
        $clientNewRequest->workspace = $request->get("workspace");
        $clientNewRequest->staff_type = $request->get("staff_type");
//          $clientNewRequest->workspace_picture = $workspace["filePath"];
//          $clientNewRequest->accommodation_picture = $accommodation["filePath"] ?? null;
        $clientNewRequest->job_description = $request->get("job_description");
        $clientNewRequest->save();


        Mail::to($email)->send(new \App\Mail\ClientNewRequest());
        return view("home.requestSubmitted", $listed);

    }
    public function requestForm(){
        $seo = CommonHelpers::seoTemplate("home");
        $listed = [];
        if (App::environment('production')) {
            $listed = $seo;
        }
        $states = NaijaStates::all();
        return view("home.requestForm", $listed)->with("states", $states);
    }

    /**
     * @return Application|Factory|View
     */
    public function getFindWork()
    {
        $seo = CommonHelpers::seoTemplate("home");
        $employers_job = EmployerJobs::orderBy('id','DESC')->where('status', 1)->take(6)->get();
        foreach ($employers_job as $row){
            $row["application_deadlines"] = Carbon::now()->diff( Carbon::parse($row->application_deadline))->days;
        }
        $artisan_services = DB::table('users')->where('status',1)->where('role','Artisan')
            ->select('*')->take(4)->orderBy('id','DESC')
            ->get();
        foreach ($artisan_services as $row){
            $row->cost = ArtisanServices::where('user_id', $row->id)->take(1)->value('cost');
            $row->title = ArtisanServices::where('user_id', $row->id)->take(1)->value('title');
            $row->rating = number_format(CommonHelpers::rating($row->identity), 1, '.', '');
        }
        $state_area = States::all();
        $category = BusinessCategory::all();
        $index_cat = self::StaticCategory();
        $listed = ['employers_job' => $employers_job,
            'artisan_services' => $artisan_services, 'state_area' =>$state_area,'category'=> $category,'index_cat'=>$index_cat];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return view("home.findWork", $listed);
    }

    /**
     * @return Application|Factory|View
     */
    public function getFindWorkers()
    {
        $seo = CommonHelpers::seoTemplate("home");

        $listed = [];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return view("home.findWorker", $listed);

    }
    /**
     * @return Application|Factory|View
     */
    public function getPricing(Request $request)
    {
        $job_id = $request->get("jobId");
        if (!empty($job_id)){
            $location = geoip()->getLocation();
            $seo = CommonHelpers::seoTemplate("home");

            Session::put("jobId", $job_id);

            $listed = [];

            if (App::environment('production')) {
                $listed = array_merge($listed,$seo);
            }
            return view("home.pricing", $listed)->with("location", $location);
        }

        return Redirect::to("/");
    }
    /**
     * @param Request $request
     * @return Locals[]|Collection
     */
    public function getStates(Request $request)
    {
        if($request->segment(2)){
            return States::where('country_id',$request->segment(2))->orderBy("name")->get();

        }else {
            return  Locals::all();
        }

    }

    /**
     * @param Request $request
     * @return Locals[]|Collection
     */
    public function getCities(Request $request)
    {
        if($request->segment(2)){
            return Cities::where('state_id',$request->segment(2))->get();

        }else {
            return  Locals::all();
        }

    }

    public function searchArtisanByCategory($id, Utils $utils)
    {
        return [
            "skills" => $utils->artisanSkills($id),
            "artisans" => User::where("role", "Artisan")->where("business_category", $id)->get()
        ];
    }
    /**
     * @return Application|Factory|View
     */
    public function allJobs(Request $request){

        /** SEO */
        $seo = CommonHelpers::seoTemplate("All Jobs");
        /** END OF SEO */
        $categories = Category::orderBy("created_at", "ASC")->get();
//        if ($request->ajax()) {
//            $category = $request->get("category");
//            $skills = $request->get("skill");
//            $location = $request->get("location");
//            if (!empty($category) && !empty($skills) && !empty($location)) {
//                $job_by_category = $utils->searchJobByCategoryAndSkill($category, $skills);
//
//            } else if (!empty($category) && !empty($skills)) {
//                $job_by_category = $utils->searchJobByCategoryAndSkill($category, $skills);
//
//            } else if (!empty($category)) {
//                $job_by_category = $utils->searchJobByCategory($category);
//            } else {
//                $job_by_category = EmployerJobs::orderBy("created_at", "ASC")->paginate(20)
//                    ->appends(request()->query());
//                $skills = ArtisanSkill::orderBy("created_at", "ASC")->where("category_id", 0)->get();
//                if (count($job_by_category) > 0) {
//                    $listed = ['employers_job' => $job_by_category, "skills" => $skills, "categories" => $categories];
//                } else {
//                    return 0;
//                }
//            }
//        }
        if ($request->ajax()) {
            $category = $request->get("category");
            $skills = $request->get("skill");
            $location = $request->get("location");
            if(!empty($category) && !empty($skills) && !empty($location)){

                $job_by_category = EmployerJobs::leftJoin("job_assigned_skills", "employer_jobs.id", "=", "job_assigned_skills.job_id")
                    ->where("job_assigned_skills.skills", 'like', '%'. $skills .'%')
                    ->where("employer_jobs.city", 'like', '%'. $location .'%')
                    ->where("employer_jobs.status", 1)
                    ->orderBy("id", "DESC")->where("business_category_id", $category)
                    ->paginate(20,$this->job_list_column())
                    ->appends(request()->query());
                $skills = ArtisanSkill::orderBy("id", "DESC")->where("category_id", $category)->get();
                if (count($job_by_category) > 0){
                    $listed = ['employers_job' => $job_by_category, "skills" => $skills, "categories" => $categories];
                }else{
                    return 0;;
                }

            }else if(!empty($category) && !empty($skills)){
                $job_by_category = EmployerJobs::leftJoin("job_assigned_skills", "employer_jobs.id", "=", "job_assigned_skills.job_id")
                    ->where("job_assigned_skills.skills", 'like', '%'. $skills .'%')
                    ->orderBy("created_at", "ASC")
                    ->where("employer_jobs.status", 1)
                    ->where("business_category_id", $category)
                    ->paginate(20,$this->job_list_column())
                    ->appends(request()->query());
                $skills = ArtisanSkill::orderBy("id", "DESC")->where("category_id", $category)->get();
                if (count($job_by_category) > 0){
                    $listed = ['employers_job' => $job_by_category, "skills" => $skills, "categories" => $categories];
                }else{
                    return 0;
                }
            }elseif(!empty($category)){
                $job_by_category = EmployerJobs::orderBy("id", "DESC")->where("business_category_id", $category)
                    ->orderBy("created_at", "ASC")
                    ->where("status", 1)
                    ->paginate(20)
                    ->appends(request()->query());
                 $skills = ArtisanSkill::orderBy("id", "DESC")->where("category_id", $category)->get();
                $listed = ['employers_job' => $job_by_category, "skills" => $skills, "categories" => $categories];

            }else{

                $job_by_category = EmployerJobs::orderBy("id", "DESC")
                    ->where("status", 1)
                    ->paginate(20)
                    ->appends(request()->query());
                $skills = ArtisanSkill::orderBy("id", "DESC")
                    ->where("category_id", 0)->get();

                if (count($job_by_category) > 0){
                    $listed = ['employers_job' => $job_by_category, "skills" => $skills, "categories" => $categories];
                }else{
                    return 0;
                }
            }
            return [
                "skills" => $skills,
                "view" => \response()->json(view('shared.components.job_search', $listed)->render())
            ];
        }else{

            $skills = ArtisanSkill::orderBy("created_at", "ASC")->get();
            $employers_job = EmployerJobs::orderBy('id','DESC')->where('status', 1)->paginate(20);
            $listed = ['employers_job' => $employers_job, "categories" => $categories, "skills" => $skills];

            if (App::environment('production')) {
                $listed = array_merge($listed,$seo);
            }
            return view('home.job_list', $listed);
        }
    }

    public function job_list_column()
    {
        return [
            "employer_jobs.id",
            "employer_jobs.featured",
            "employer_jobs.job_title",
            "employer_jobs.job_description",
            "employer_jobs.basic_salary",
            "employer_jobs.allowances",
            "employer_jobs.city",
            "employer_jobs.industry",
            "employer_jobs.business_category_id",
            "employer_jobs.job_status",
            "employer_jobs.compensation_type",
            "employer_jobs.created_at",
            "employer_jobs.identity",
            "employer_jobs.closed",
            "employer_jobs.url"
        ];
    }
    /*******************************
     * @return Application|Factory|View
     */
    public function getAboutUs(){
        /** SEO */
        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view('home.about',$listed);
    }

    public function getServices(){
        /** SEO */
        $seo = CommonHelpers::seoTemplate("Services");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view('home.services',$listed);
    }

    /**
     * @return Application|Factory|View
     */
    public function getFaqs(){

        /** SEO */
        $seo = CommonHelpers::seoTemplate("FAQ");
        /** END OF SEO */
        $listed =[];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view('home.faq',$listed);
    }

    /**
     * @return Application|Factory|View
     */
    public function getContactus(){

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Contact Us");
        /** END OF SEO */
        $listed = [];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view('home.contact-us',$listed);
    }

    /**
     * @return Application|Factory|View
     */
    public function allServices(Request $request){

        /** SEO */
        $seo = CommonHelpers::seoTemplate("All Candidates");
        /** END OF SEO */
        if($request->ajax()){

            $category = $request->get("category");
            $skill = $request->get("skill");
            $location = $request->get("location");

            if (!empty($category) && !empty($skill) && !empty($location)){

                $artisan_services = User::join("artisans_assigned_skills", "users.id", "=", "artisans_assigned_skills.user_id")
                    ->where("users.city", 'like', '%'. $location .'%')
                    ->where("users.role", "Artisan")
                    ->where("users.status", 1)
                    ->where(function ($query) {
                        $query->whereNull('archive')
                            ->orWhere('archive', 0);
                    })
                    ->where("artisans_assigned_skills.skills", 'like', '%'. $skill .'%')
                    ->orderBy("users.id", "DESC")
                    ->paginate(20,[
                        "users.full_name",
                        "users.availability",
                        "users.profile_image",
                        "users.identity",
                        "users.city",
                        "users.business_category"
                    ])->appends(request()->query());
            }else if(!empty($category) && !empty($skill)){

                $artisan_services = User::join("artisans_assigned_skills", "users.id", "=", "artisans_assigned_skills.user_id")
                    ->where("artisans_assigned_skills.skills", 'like', '%'. $skill .'%')
                    ->where("users.role", "Artisan")
                    ->where("users.status", 1)
                    ->where(function ($query) {
                        $query->whereNull('archive')
                            ->orWhere('archive', 0);
                    })
                    ->orderBy("users.id", "DESC")
                    ->paginate(20,[
                        "users.full_name",
                        "users.availability",
                        "users.profile_image",
                        "users.identity",
                        "users.city",
                        "users.business_category",
                        "identity"
                    ])->appends(request()->query());
            }else if(!empty($category)){
                $artisan_services =  User::where("business_category", $category)
                    ->where("role", "Artisan")
                    ->where("status", 1)
                    ->where(function ($query) {
                        $query->whereNull('archive')
                            ->orWhere('archive', 0);
                    })
                    ->orderBy("id", "DESC")
                    ->paginate(20,[
                        "full_name",
                        "availability",
                        "profile_image",
                        "identity",
                        "city",
                        "business_category",
                        "identity"
                    ])->appends(request()->query());
            }else{

                $artisan_services =  User::where("role", "Artisan")
                    ->where("status", 1)
                    ->where(function ($query) {
                        $query->whereNull('archive')
                            ->orWhere('archive', 0);
                    })
                    ->orderBy("id", "DESC")
                    ->paginate(20,[
                        "full_name",
                        "availability",
                        "profile_image",
                        "city",
                        "business_category",
                        "identity",
                        "identity"
                    ])->appends(request()->query());
            }

            $skills = ArtisanSkill::where("category_id", $category)->orderBy("created_at", "ASC")->get();
            return [
                "skills" => $skills,
                "view" => \response()->json(view('shared.components.artisan_search', compact("artisan_services"))->render())
            ];
        }else{
            $artisan_services = DB::table('users')
                ->where('status', 1)
                ->where('role', 'Artisan')
                ->where(function ($query) {
                    $query->whereNull('archive')
                        ->orWhere('archive', 0);
                })
                ->select('*')
                ->orderBy('created_at', 'DESC')
                ->paginate(20);
        }


        foreach ($artisan_services as $row){
            $row->cost = ArtisanServices::where('user_id', $row->id)->take(1)->value('cost');
            $row->title = ArtisanServices::where('user_id', $row->id)->take(1)->value('title');
            $row->rating = number_format(CommonHelpers::rating($row->identity), 1, '.', '');
        }

        $categories = Category::all(["name", "id"]);
        $listed = ['artisan_services' => $artisan_services, "categories" => $categories];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view('home.all_services', $listed);
    }


    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function getCategoryJobs(Request $request){

        $title = Category::where('link',$request->segment(3))->value('title');
        $business_category_id = Category::where('link',$request->segment(3))->value('id') ?? 0;
        $employers_job = EmployerJobs::where('business_category_id', $business_category_id)
                            ->where('status', 1)->where("job_status", "Recent")
                            ->orderBy("created_at", "DESC")
                            ->get();

        /** SEO */
        $seo = CommonHelpers::seoTemplate($request->segment(3));
        /** END OF SEO */

        $listed = ['employers_job' => $employers_job, "titleDesc" => $title];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view('home.all_category_jobs', $listed);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function getSearchResult(Request $request){

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Search -".$request->keyword);
        /** END OF SEO */

        $state_area = States::all();
        $category = BusinessCategory::all();

        if(!empty($request->keyword) && empty($request->city) && empty($request->job_category)){
            $results = EmployerJobs::select('*')->where('job_title','LIKE','%'.$request->keyword.'%')->where('status', 1)->paginate(40);

        }else{
            $results = EmployerJobs::select('*')->where('job_title','LIKE','%'.$request->keyword.'%')
                ->where('state','LIKE','%'.$request->city.'%')->where('business_category_name','LIKE','%'.$request->job_category.'%')->where('status', 1)->paginate(40);
        }

        $listed = ['results' => $results, 'state_area' => $state_area, 'category' => $category];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view('home.search', $listed);

    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function JobsByURL(Request $request){

        $url = $request->segment(2);
        if(isset(Auth::user()->role) && Auth::user()->role === "Admin" || isset(Auth::user()->role) && Auth::user()->role === "Employer"){
            $result =  EmployerJobs::where('url', $url)->get();
        }else {
            $result =  EmployerJobs::where('url', $url)->get();
        }
        $category_id =  EmployerJobs::where('url', $url)->value("business_category_id");

        $related_jobs = EmployerJobs::inRandomOrder()->orderBy('id','DESC')
            ->where('status', 1)
            ->where("business_category_id", $category_id)
            ->take(3)
            ->get();
        /** SEO */
        if (count($result) > 0){
            $str = explode('-', $result[0]->basic_salary);
            $basic_salary =  substr($str[0], 3);
            $salary = ( $basic_salary > 0) ?  $result[0]->basic_salary : "Pay Per Job";
            $desc = "Job Location - ".$result[0]->city." ".$result[0]->state.", Salary - ". $salary;
            $seo = CommonHelpers::seoTemplate("Jobs (".$result[0]->job_title.")", $desc);
            /** END OF SEO */
            $job_skills = JobAssignedSkills::where("job_id", $result[0]->id)->get(['skills']);
            $job_description = $result[0]->job_description;
            $listed = ['result' => $result, 'related_jobs' =>$related_jobs, "job_skills" => $job_skills, 'job_description' => $job_description];
            if (App::environment('production')) {
                $listed = array_merge($listed,$seo);
            }
            return view('home.job_details', $listed);
        }
    }


    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function getUserDetails(Request $request, Utils $utils){


        if($request->status){
            $request->session()->put('status', $request->status);
        }
        $id = $request->segment(2);
        $skill_type = "TS";
        $user_id = User::where('identity', $id)->get();
        if ($user_id->count()  > 0)
            $user_id = $user_id[0]->id;
         $user = $utils->getCandidateTechnicalSkills($id, $skill_type, $user_id );
        $skill_type = "SS";

        if (User::where("identity", $id)->where("archive", 1)->exists())
            return Redirect::to("account/login");

        $users_with_ss = User::where('identity', $id)->with(["SkillAssessmentMerging" => function($q) use($skill_type) {
            $q->where('skill_type', '=', $skill_type); // '=' is optional
        }, "SkillAssessmentAverage" => function($q) use($user_id) {
            $q->where('user_id', '=', $user_id); // '=' is optional
        }])->orderBy("created_at", "DESC")->get();

        if ($user->count() > 0) {
            $awards = AwardsAndCertificates::where('user_id', $user[0]->id)->orderBy("id", 'DESC')->get();
            $services = ArtisanServices::where('user_id', $user[0]->id)->get();
            $education = Education::where('user_id', $user[0]->id)->get();
            $experience = Experience::where('user_id', $user[0]->id)->get();
            $reviews = CustomerRating::where('user_id', $id)->where("approved", 1)->get();
            $gallery = ArtisanGallery::where('user_id', $user[0]->id)->get();
            $artisan_assigned_skills = ArtisansAssignedSkills::where("user_id", $user[0]->id)->get();
            $status = Session::get('status');
            $technicalSkillAssessment = SkillAssessment::where("skill_type", 'TS')->get(["id", "identity", "title"]);
            $softSkillAssessment = SkillAssessment::where("skill_type", 'SS')->get(["id", "identity", "title"]);
            $skillAssessmentAverage = SkillAssessmentAverage::where("user_id", $user[0]->id)->get(["average"]);
            /** SEO */
            $seo = CommonHelpers::seoTemplate("Artisan (" . $user[0]->full_name . ")");
            /** END OF SEO */
            $listed = [
                "artisan_assigned_skills" => $artisan_assigned_skills,
                "users_with_ss" => $users_with_ss,
                "skillAssessmentAverage" => $skillAssessmentAverage,
                "softSkillAssessment" => $softSkillAssessment,
                "technicalSkillAssessment" => $technicalSkillAssessment,
                'user' => $user,
                'awards' =>$awards,
                'education' => $education,
                'experience' => $experience,
                'reviews' => $reviews,
                'gallery' =>$gallery,
                'status' =>$status,
                'services' =>$services,
                'user_id' => $user_id
            ];
            if (App::environment('production')) {
                $listed = array_merge($listed,$seo);
            }
            return view('home.candidates_details', $listed);
        }

    }

    public function mergeSkillToArtisan(Request $request){
        $identity = $request->post("identity");
        $ids =$request->post("skillAssessment");
        $skill_type =$request->post("skill_type");
        $request->validate([
            "skillAssessment"    => "required|array|min:1",
            "skillAssessment.*"  => "required|string|distinct|min:1",
        ]);
        foreach ($request->post("skillAssessment") as $key => $skill_id){

            if (!SkillAssessmentsMergings::where("user_id", $identity)->where("skill_assessment_ids", $skill_id)->exists()){
                SkillAssessmentsMergings::create([
                    'user_id' => $identity,
                    'skill_assessment_ids' => $skill_id,
                    'skill_type' =>  $skill_type
                ]);
            }
        }
        return redirect()->back()->with("response", "Skill(s) Have been added to the artisan");
    }

    public function rateArtisans(Request $request, Utils $utils){

        $request->validate([
            "skill_id" => "required",
            "rating" => "required",
            "skills" => "required",
            "user_id" => "required",
            "employer" => "required"
        ]);

        $skill_id = $request->post("skill_id");
        $rating = $request->post("rating");
        $skills = $request->post("skills");
        $user_id = $request->post("user_id");
        $employer_id = $request->post("employer") ? $request->post("employer") : Auth::user()->id;
        $total = 0;
        $no_of_employer = 0;


        foreach ($request->get('rating') as $key => $rating) {
            $utils->rateArtisan($user_id, $employer_id, $skills[$key], $rating, $key, $skills);
        }
        return redirect()->back()->with("response", "Rating submitted Successfully...");
    }
    /**
     * @return Application|Factory|View
     */
    public function getBlueCollarStaffing() {

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Blue Collar Staffing");
        /** END OF SEO */

        $listed = [];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view('home.staffing-solutions', $listed);
    }


    /**
     * @return Application|Factory|View
     */
    public function getEmployerStep2Form(Request  $request) {

        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|max:255|unique:users,phone',
            'password' => 'required|string|min:6|confirmed',
            'g-recaptcha-response' => 'required',
//            'logo' => 'mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        /** SEO */
        $seo = CommonHelpers::seoTemplate("Employer form");
        /** END OF SEO */


        $url = "https://www.google.com/recaptcha/api/siteverify";
        $recaptcha_response = $request->get('g-recaptcha-response');

        $body = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $recaptcha_response,
            'remoteip' => IpUtils::anonymize($request->ip()) //anonymize the ip to be GDPR compliant. Otherwise just pass the default ip address
        ];

        $response = Http::asForm()->post($url, $body);

        $result = json_decode($response);

        if ($response->successful() && $result->success == true) {

        } else {
            return  Redirect::back()->with("response", "You spent more than 2 minutes on filling the form");
        }



        $states = States::all();
        $countries = Countries::all();
        $category =  BusinessCategory::all();

        $logo = '';
        if($request->hasFile('logo')){
            $utils = new Utils();
            $logo = $utils->UploadFile($request->file("logo"), "logos");
            $logo = $logo["filePath"];
        }

        $email = $request->get("email");
        $password = $request->get("password");
        $phone = $request->get("phone");
        $listed = ['logo' => $logo, 'states' => $states, 'category' => $category, 'countries' => $countries];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return view('home.employer-second-phase', $listed)->with(compact("phone", "email", "password", 'logo'));
    }

    /**
     * @return Application|Factory|View
     */
    public function getEmployerForm() {

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Employer form");
//        /** END OF SEO */
//
        $states = States::all();
        $category =  BusinessCategory::all();

        $listed = ['states' => $states, 'category' =>$category];


        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view('home.employer-form', $listed);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function saveEmployerForm(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string',
            'email' => 'email|max:255|unique:users',
            'phone' => 'required|numeric|unique:users',
        ]);
//        \Illuminate\Support\Facades\Log::info("####### Transfer to controller ######");
        return $this->createEmployerAccount($request);
    }


    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function getThisJobApplicationForm(Request $request) {

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Job form");
        /** END OF SEO */

        $url = $request->segment(2);
        $result =  EmployerJobs::where('url', $url)->where('status', 1)->get();
        $states = States::all();

        $listed = ['result' => $result, 'states' =>$states];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view('home.apply_for_job',$listed);
    }

    /**
     * @return Application|Factory|View
     */
    public function getJobApplicationForm() {
        /** SEO */
        $seo = CommonHelpers::seoTemplate("Job form");
        /** END OF SEO */

        $states = States::all();
        $listed = ['states' =>$states];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view('home.job-application-form',$listed);
    }


    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function saveJobApplication(Request $request, Utils $utils)
    {
        if(EmployerJobs::where("id", $request->get("job_id"))->where("closed", 1)->where("status", 1)->exists()){
            return back()->withInput()->with('response', 'Job Application is Closed');
        }
        if(User::where("id", Auth::user()->id)->value("block") == 1)
            return back()->withInput()->with('response', 'You are no longer allowed to apply for jobs on our website. Kindly contact our support team: support@artisanoga.com');

        $employer_id =  EmployerJobs::where('id',$request->job_id)->value('user_id');
        $job_merging = new JobMerging();
        $job_merging->user_id = Auth::user()->id;
        $job_merging->employer_id = $employer_id;
        $job_merging->status = 2;

        $details = [
            "full_name" => Auth::user()->full_name,
            "job" => EmployerJobs::where("id", $request->get("job_id"))->value("job_title")
        ];
        $to_name = "Recruitment Teams";
        $to_email = "artisanogaltd@gmail.com";
        $details = [
            "full_name" => Auth::user()->full_name,
            "job" => EmployerJobs::where("id", $request->get("job_id"))->value("job_title")
        ];
        $job_state = EmployerJobs::where("id", $request->get("job_id"))->value("state");
        $candidate_state = Auth::user()->state;
        $job_id =  $request->job_id;

        $job_category_id = EmployerJobs::where("id", $request->get("job_id"))->value("business_category_id");
        $candidate_category_id = Auth::user()->category_id;
        $application_identity = $utils->generateIdentity();
        if(JobMerging::where("user_id", Auth::user()->id)->where("job_id", $request->job_id)->count() > 0){
            return back()->withInput()->with('error', 'You have applied before');
        }else{

            $milliseconds = floor(microtime(true) * 1000);
            $identity = CommonHelpers::generateCramp("job");
            $job_merging->job_id = $job_id;
            $job_merging->identity = $identity;
            $job_merging->save();

            ArtisansAssignmentLogs::create([
                "artisan_id" => Auth::user()->id,
                "job_id" => $job_id,
                "employer_id" => $employer_id,
                "recruiter_id" => 1,
                "job_merging_id" => $job_merging->id,
                "identity" => CommonHelpers::generateCramp("logs"),
                "approved" => 0
            ]);
//            Mail::mailer('IT')->send('emails.ArtisanJobApplyNotification', $details, function($message) use ($to_name, $to_email) {
//                $message->to($to_email, $to_name)
//                    ->subject('New Job Application Alert');
//                $message->from('itdepartment@artisanoga.com','IT Department');
//            });
            return back()->withInput()->with('response', 'Success!! Your application has been submitted and will be reviewed');
        }

    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            "password" => "required|min:|confirmed",
            "identity" => "required"
        ]);

        $status = User::where("identity", $identity)->value("status");
        if ($status == 1) {
            return  redirect()->route('login.log');
        }
        $password = $request->get("password");
        $identity =  $request->get("identity");
        User::where("identity", $identity)->update([ "password" => Hash::make($password), "status" => 1]);
        $email = User::where("identity", $identity)->value("email");
        if (auth::attempt([
            'email' =>$email,
            'password' => $password
        ]))
            return  redirect()->route('employer.job');

    }
    public function showPassword($identity)
    {
        return view("home.update-password")->with(compact('identity'));

    }


    /**
     * @return Application|Factory|View
     */
    public function registerAsArtisanByReferral($referralCode) {

        if (ReferralCodes::where("name", $referralCode)->exists()){

            $visitor = Visitors::findOrFail(1);
            $visitor->visitors_by_link_count += 1;
            $visitor->save();

            $user_id = ReferralCodes::where("name", $referralCode)->value("user_id");
            $seo = CommonHelpers::seoTemplate("Registration");
            $countries = Countries::where("continent", "Africa")->orderBy("name", )->get();
            $states         = States::all();
            $services = BusinessCategory::all();
            $categories = Category::all();
            $artisan_skills = ArtisanSkill::all();
            $listed = ['user_id' => $user_id, 'states' =>$states, 'countries' => $countries, 'services' => $services, 'artisan_skills' => $artisan_skills, "categories" => $categories];
            if (App::environment('production')) {
                $listed = array_merge($listed,$seo);
            }
            return view('home.register_as_artisan', $listed);
        }else{
            echo "Unauthorized Access";
        }


    }


    /**
     * @return Application|Factory|View
     */
    public function registerAsArtisan(Request $request) {
        $code = $request->get("code");

        if (!empty($code)) {
            Session::put("code", $code);
        }

        $seo = CommonHelpers::seoTemplate("Registration");
        $countries = Countries::where("continent", "Africa")->orderBy("name", )->get();
        $states         = States::all();
        $services = BusinessCategory::all();
        $categories = Category::all();
        $artisan_skills = ArtisanSkill::all();
        $listed = [
                    'user_id' => $code,
                    'states' =>$states,
                    'countries' => $countries,
                    'services' => $services,
                    'artisan_skills' => $artisan_skills,
                    "categories" => $categories
                    ];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return view('home.register_as_artisan', $listed);
    }

    /**
     * @return Application|Factory|View
     */
    public function registerArtisanStep5(Request $request) {

        $request->validate([
            'categories' => "required",
            'years_of_experience' => "required|numeric",
            'description' => "required|string",
            'resumes' => "sometimes|required|max:3000|mimes:jpeg,jpg,png,gif",
        ]);
        $form4Data = [
            'categories' => $request->get("categories"),
            'years_of_experience' => $request->get("years_of_experience"),
            'serviceDescription' => $request->get("description"),
            'resumes' => $request->get("resumes")
        ];
        Session::put("form4Data", $form4Data);
        $listed = [];
        if($request->hasFile('resumes')) {
            $utils = new Utils();
            $passport = $utils->UploadFile($request->file("resumes"), "tmp_resumes");
        }


        if (App::environment('production')) {
            $seo = CommonHelpers::seoTemplate("Registration");
            $listed = array_merge($listed,$seo);
        }
        return view("home.step-5", compact("listed"));
    }
    /**
     * @return Application|Factory|View
     */
    public function registerArtisanStep4(Request $request) {

        $request->validate([
            'education_qualification' => ['required', 'in:primary,secondary,technical,College_of_Education,Polytechnic,University, No Education'],
            'school_name' => ['required_if:education_qualification,primary'],
            'year' => ['required_if:education_qualification,primary'],
            'certificate' => ['required_if:education_qualification,primary'],
        ]);
        $form3Data = [
            'education_qualification' => $request->get("education_qualification"),
            'school_name' => $request->get("school_name"),
            'year' => $request->get("year"),
            'certificate' => $request->get("certificate"),
            'course_name' => $request->get("course_name"),
        ];
        Session::put("form3Data", $form3Data);
        $categories = Category::all();
        $listed = [];
        if (App::environment('production')) {
            $seo = CommonHelpers::seoTemplate("Registration");
            $listed = array_merge($listed,$seo);
        }
        return view("home.step-4", compact("listed","categories"));
    }
    /**
     * @return Application|Factory|View
     */
    public function registerArtisanStep3(Request $request) {

        $request->validate([
            'DateOfBirth' => 'required|string',
            'job_type' => 'required|string',
            'streetAddress' => 'required|string',
            'country' => 'required|string',
            'states' => 'required|string',
        ]);
        $form2Data = [
            'DateOfBirth' => $request->get("DateOfBirth"),
            'job_type' => $request->get("job_type"),
            'streetAddress' => $request->get("streetAddress"),
            'country' => $request->get("country"),
            'states' => $request->get("states"),
        ];

        Session::put("form2Data", $form2Data);
        $listed = [];
        if (App::environment('production')) {
            $seo = CommonHelpers::seoTemplate("Registration");
            $listed = array_merge($listed,$seo);
        }
        return view("home.step-3", compact("listed"));
    }
    /**
     * @return Application|Factory|View
     */
    public function registerArtisanStep2(Request $request) {

        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'email|max:255|unique:users',
            'phone' => 'required|numeric|unique:users',
            'password' => 'required|string',
            'passport' => 'required|max:2048|mimes:jpeg,png,jpg,gif',
        ]);
        if($request->hasFile('passport')){
            $utils = new Utils();
            $passport = $utils->UploadFile($request->file("passport"), "tmp_passport");

            $form1Data = [
                'first_name' => $request->get("first_name"),
                'last_name' => $request->get("last_name"),
                'email' => $request->get("email"),
                'phone' => $request->get("phone"),
                'password' => $request->get("password"),
                'passport' => $request->get("passport"),
            ];
            $countries = Countries::all();
            $listed = [];
            Session::put("form1Data", $form1Data);
            if (App::environment('production')) {
                $seo = CommonHelpers::seoTemplate("Registration");
                $listed = array_merge($listed,$seo);
            }
            return view("home.step-2", compact("listed", "countries"));
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function registerAsArtisanv2() {
        $seo = CommonHelpers::seoTemplate("Registration");
        $countries = Countries::all();
        $states         = States::all();
        $services = BusinessCategory::all();
        $categories = Category::all();
        $artisan_skills = ArtisanSkill::all();
        $listed = ['states' =>$states, 'countries' => $countries, 'services' => $services, 'artisan_skills' => $artisan_skills, "categories" => $categories];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return view('home.step-1', $listed);
    }

    /**
     * @return Application|Factory|View
     */
    public function registerAsJobbermanCandidate() {

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Enroll");
        /** END OF SEO */

        $states         = States::all();
        $state_area     =  Locals::all();

        $listed = ['states' =>$states, 'state_area' =>$state_area];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return view('home.register_as_jobberman_candidate', $listed);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View|RedirectResponse
     */
    public function registerAsArtisan2(Request $request, Utils $utils) {
        /** SEO */
        $seo = CommonHelpers::seoTemplate("Register As An Artisan");
        /** END OF SEO */

        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'email|max:255|unique:users',
            'phone' => 'required|numeric|unique:users',
            'artisan_skills' => 'required|array',
            'password' => 'required|string|same:password_confirmation',
            'password_confirmation' => 'required|string',
            'passport' => 'required|max:2048|mimes:jpeg,png,jpg,gif,PNG',
            'resume' => 'sometimes|max:2048|mimes:pdf',
            'DateOfBirth' => 'required|string',
            'StreetAddress' => 'required|string',
            'country' => 'required|int',
            'states' => 'required|string',
            'job_type' => 'required|string',
            'city' => 'required|string',
            'categories' => 'required|string',
            'employment_history' => 'required|string',
            'education_qualification' => 'required|string',
            'guarantor_address' => 'required|string',
            'guarantor_phone' => 'required|string',
            'guarantor_name' => 'required|string',
            'gender' => 'required|string',
//            'workPhotos' => [
//                'nullable',
//                'string',
//                function ($attribute, $value, $fail) {
//                    $requiredValues = ['fashion', 'male tailor', 'bed man'];
//                    if (in_array($value, $requiredValues)) {
//                        $fail("The {$attribute} field is required when its value is one of: " . implode(', ', $requiredValues));
//                    }
//                },
//            ],

//                'employment_description'  => 'required_if:employment_history,==,Employment History',
//                'employment_end_year'  => 'required_if:employment_history,==,Employment History',
//                'employment_start_year'  => 'required_if:employment_history,==,Employment History',
//                'employment_role'  => 'required_if:employment_history,==,Employment History',
//                'employment_company_name'  => 'required_if:employment_history,==,Employment History',
//                'categories' => 'required',
//                'school_description' => 'required_if:education_qualification,==,primary,secondary,technical',
//                'school_year' => 'required_if:education_qualification,==,primary,secondary,technical',
//                'school_name' => 'required_if:education_qualification,==,primary,secondary,technical',
//                'course_name' => 'required_if:education_qualification,==,College_of_Education,polytechnic,university',


        ],[
            "artisan_skills.array" => "Please select a skill"
        ]);
        $email = $request->get("email");

        DB::transaction(function () use ($request, $utils, $email) { // Use the $request and $utils in the closure
            $resume = "";
            $passport = "";


            if($request->hasFile('passport')){
                $utils = new Utils();
                $passport = $utils->UploadFile($request->file("passport"), "passports");
            }
            if($request->hasFile('resumes')){
                $utils = new Utils();
                $resume = $utils->UploadFile($request->file("resumes"), "resumes");
            }

            if(isset($passport["failed"]) && $passport["failed"] == true) {
                return redirect()->back()->with("error", $passport["message"])->withInput();
            }
            $identity               = CommonHelpers::generateCramp("user");

            $category  =            BusinessCategory::all();
            $identity               = CommonHelpers::generateCramp("user");
            $verify                 = CommonHelpers::code_ref(6);
            $state                  = States::where('id',$request->get("state"))->value('name');


            $user                   = new User();
            $user->role             = "Artisan";
            $user->full_name        = $request->get("first_name") . " " . $request->get("last_name");;
            $user->email            = $email;
            $user->gender            = $request->get("gender");
            $user->password         = bcrypt($request->get("password"));
            $user->phone            = $request->get("phone");
            $user->date_of_birth    = $request->get("DateOfBirth") ?? null;
            $user->job_type         = $request->get("job_type") ;
            $user->street_address         = $request->get("StreetAddress") ;
            $user->country         = $request->get("country") ?? null;
            $user->state         = $request->get("states") ?? null;
            $user->city         = $request->get("city") ?? null;
            $user->business_category = $request->get("categories");
            $user->work_experience  = $request->get("years_of_experience");
            $user->identity         = $identity;
            $user->verify_code      = $verify;
            $user->is_verified      = 1;
            $user->service_description = $request->ServiceDescription;
            $user->profile_image = $passport["filePath"] ?? null;
            $user->education_qualification = $request->education_qualification;
            $user->employment_history = $request->employment_history;
            $user->guarantor_name = $request->guarantor_name;
            $user->guarantor_phone = $request->guarantor_phone;
            $user->guarantor_email = $request->guarantor_email;
            $user->guarantor_address = $request->guarantor_address;
            $user->whatsapp_number = $request->whatsapp;
            $user->job_preference = $request->get("job_type");
            $user->resume = $resume["filePath"] ?? null;
            if (!empty($request->get("referral"))){
                $user->referred_by_link = 1;
                $user->referred_by_who = $request->get("referral");
            }
            $user->resume = $resume["filePath"] ?? null;
            $user->save();
            $insert_id = $user->id;

            $code = Session::get("code");
            $code1 = $request->get("referral");

            if (!empty($code)){
                $agent = AgentLinks::where("agent_code", $code)->first();
                $agentCandidate =  new AgentCandidates();
                $agentCandidate->agent_id = $agent->agent_id;
                $agentCandidate->candidate_id =$insert_id;
                $agentCandidate->save();
            }



            if($request->education_qualification != "No Education"){
                $post = new Education;
                $post->user_id =  $insert_id;
                $post->title = $request->school_name;
                $post->purpose = $request->course_name ?? null;
                $post->desc = $request->school_description;
                $post->year = $request->school_year;
                $post->save();
            }


            if($request->employment_history != "No Employment History"){
                $post = new Experience;
                $post->user_id =  $insert_id;
                $post->title = $request->company_name;
                $post->purpose = $request->role;
                $post->desc = $request->service_description;
                $post->start_year = $request->start_year;
                $post->end_year = $request->end_year;
                $post->save();
            }

            if (count($request->get("artisan_skills")) > 0){
                foreach ($request->get("artisan_skills") as $key => $skills){
                    $artisan_skill = new ArtisansAssignedSkills();
                    $artisan_skill->user_id = $insert_id;
                    $artisan_skill->skills = $skills;
                    $artisan_skill->save();
                }
            }

            if($request->hasFile('workPhotos')){

                $workPhotos = $request->file('workPhotos');
                $utils->uploadWorkPhotos($workPhotos, $insert_id);
            }
            if(!empty($email)){
                $details    =   [
                    'name'=>$request->get("fullname"),
                    'email'=> $email,
                    'link' => url('verify-account/'.$identity.'/'.$verify),
                    "code" => $verify,
                ];
                Mail::to($email)->send(new \App\Mail\VerificationEmail($details));

    //                Mail::to($request->get("email"))->send(new WelcomeToArtisanOga($details));
            }


           return true;
        }, $attempts = 5);

//        Session::forget("code");
        Session::put("emailToVerify", $email);
//        return redirect()->route('login.log')
//            ->with('response', 'Registration Successful, Kindly login');
        return redirect()->route('registration.verify-code')
                ->with("email", $email);

    }

    public function tailors(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.tailors", $listed);
    }

    public function cleaners(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.cleaners", $listed);
    }
    public function factoryWorkers(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.factory_workers", $listed);
    }
    public function constructionWorkers(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.construction_workers", $listed);
    }
    public function drivers(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.drivers", $listed);
    }
    public function privacyPolicy(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.privacy_policy", $listed);
    }
    public function chefs_and_cooks(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.chef_and_cooks", $listed);
    }
    public function electricians(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.electricians", $listed);
    }
    public function generatorTechnicians(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.generator-technicians", $listed);
    }
    public function plumbers(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.plumbers", $listed);
    }
    public function painters(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.painters", $listed);
    }
    public function healthCareWorkers(){

        $seo = CommonHelpers::seoTemplate("About Us");
        /** END OF SEO */

        $listed =[];
        if (App::environment('production')) {
            $listed = $seo;
        }
        return view("home.footer.health-care-workers", $listed);
    }
    public function checkData(Request $request)
    {
        if(!empty($request->get("email"))){
            $count = User::where("email", $request->get("email"))->count();
            return response()->json([
                "name" => "email",
                "email" => $count
            ]);
        }
        else{
            $count = User::where("phone", $request->get("phone"))->count();
            return response()->json([
                "name" => "phone",
                "phone" => $count
            ]);
        }
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function saveArtisan(Request $request)
    {

        $step_one       = $request->old_request;
        $email          =  $step_one[3];
        $phone          = $step_one[7];
        $fullname       = $step_one[2];
        $password       = $step_one[5];
        $state          = $step_one[11];
        $dob            = $step_one[8];
        $job_type         = $step_one[9];
        $street         = $step_one[10];
        $country     = $step_one[11];
        $state     = $step_one[12];
        $city     = $step_one[13];


        if(!empty( $email)){
            $check = User::where('email', $email)->count();
            if($check > 0){
                return redirect()->route('index.register.artisan')->with('error', 'Email Address already exist');
            }
        }
        if(!empty($phone)){

            $check = User::where('phone', $phone)->count();
            if($check > 0){
                return redirect()->route('index.register.artisan')->with('error', 'Phone Number already exist');
            }
        }

        $bus_category = $request->BusinessCategory;
        $check_ = BusinessCategory::where('title',$bus_category)->count();
        if($check_ == 0){
            return redirect()->route('index.register.artisan')->with('error', 'Invalid Category');
        }

        $identity               = CommonHelpers::generateCramp("user");
        $verify                 = CommonHelpers::code_ref(6);

        $state                  = States::where('id',$state)->value('name');
        $post                   = new User();
        $post->role             = "Artisan";
        $post->full_name        = $fullname;
        $post->email            = $email;
        $post->password         = bcrypt($password);
        $post->phone            = $phone;
        $post->date_of_birth    = $dob ?? null;
        $post->job_type         = $job_type;
        $post->street_address   = $street;
        $post->country             = $country ?? null;
        $post->city             = $city ?? null;
        $post->state            = $state ?? null;
        $post->work_experience  = $request->WorkExperience;
        $post->business_category = $request->BusinessCategory;
        $post->website_address  = $request->WebsiteAddress;
        $post->service_description = $request->ServiceDescription;
        $post->identity         = $identity;
        $post->verify_code      = $verify;

        $post->save();

        if(!empty($email)){
            $details    =   [
                'name'=>$fullname,
                'email'=>$email,
                'link' => url('verify-account/'.$identity.'/'.$verify)
            ];
            Mail::to($email)->send(new WelcomeToArtisanOga($details));
        }


        return redirect()->route('login.log')->with('response', 'Your registration was successful, please login');
    }


    /**
     * @return Application|Factory|View
     */
    public function getLogin(){

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Login");
        /** END OF SEO */

        $listed = [];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        $id = "";
        if (isset($_GET["id"]))
            $id = $_GET["id"];

        return view('home.login', $listed)->with("id", $id);

    }
    public function getEmployerLogin(){
        /** SEO */
        $seo = CommonHelpers::seoTemplate("Login");
        /** END OF SEO */

        $listed = [];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }

        return view('home.employer_login',$listed);

    }


    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function ChangeUserPassword(Request $request): RedirectResponse
    {
        $user = User::find(Auth::user()->id);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withInput()->with('response', "The current password is incorrect");
        }

        $validator = Validator::make($request->all(), [
            'new_password' => ['nullable', 'string'],
            'confirm_new_password' => ['nullable', 'required_with:new_password', 'same:new_password']
        ]);

        if ($validator->fails()) {
            return back()->withInput()->with('response', "Password didn't match or your current password is wrong");
        }

        $password                   =   $request->new_password;
        $encrypt_pass               =   Hash::make($password);
        $Users                      =   User::find(Auth()->user()->id);
        $Users->password            =   $encrypt_pass;
        $Users->update();

        Auth::logout();
        return Redirect::to("account/login")->with('response','Password Updated Successfully');
    }


    /**
     * @return Application|Factory|View
     */
    public function terms(){

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Login");
        /** END OF SEO */

        $listed = [];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return view('home.terms', $listed);

    }

    public function teachers(){

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Login");
        /** END OF SEO */

        $listed = [];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return view('home.footer.teachers', $listed);

    }

    /**
     * @return Application|Factory|View
     */
    public function Tailoring(){
        return view('home.tailoring');
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function SubmitEmployerReviews(Request $request)
    {
        if($request->rating_pro):
            $data = CommonHelpers::StoreReviews($request, "Employer");
            if($data["user_id"]){
                return redirect()->back()->with('response','Review was successful');
            }
        endif;
        return redirect()->back()->with('error','You have previously sent a review...');
    }


    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function SubmitReviews(Request $request)
    {
        if($request->rating_pro):
            $data = CommonHelpers::StoreReviews($request, "Artisan");
            if($data["user_id"]){
                return redirect()->back()->with('response','Review was successful');
            }
        endif;
        return redirect()->back()->with('error','You have previously sent a review...');
    }


    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function SubmitContactCandidate(Request $request): RedirectResponse
    {
        $message = "Thank you for your interest in hiring ".$request->full_name." Kindly submit your job vacancy in order to hire the candidate";
        return redirect()->back()->with('response',$message);
    }

    /**
     * @return RedirectResponse
     */
    public function SubmitContactPhoneCandidate(): RedirectResponse
    {
        $message = "To view this candidate's phone number, kindly submit your job vacancy.";
        return redirect()->back()->with('response',$message);
    }


    /**
     * @param Request $request
     * @return Application|RedirectResponse|Redirector
     */
    public function storeContactus(Request $request){


        $validator = Validator::make($request->all(), [
            'fullname'                        => 'required|string|max:255',
            'message'                     => 'required|string|max:255',
            'phone'                       => 'required|string|max:255',
            'email'                       => 'required|string|email|max:255',
            'subject'                      => 'required|string|max:255',
            'g-recaptcha-response' => 'required'

        ]);


        $url = "https://www.google.com/recaptcha/api/siteverify";
        $recaptcha_response = $request->get('g-recaptcha-response');

        $body = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $recaptcha_response,
            'remoteip' => IpUtils::anonymize($request->ip()) //anonymize the ip to be GDPR compliant. Otherwise just pass the default ip address
        ];

        $response = Http::asForm()->post($url, $body);

        $result = json_decode($response);

        try {
            if ($response->successful() && $result->success == true) {

            } else {
                return Redirect::back()->with("response", "You spent more than 2 minutes filling the form. Try again");
            }
        }catch (Exception $error){

            return $error;
        }



        if ($validator->fails()) {
            return redirect('/contact-us')
                ->withErrors($validator)
                ->withInput();
        }

        $post = new ContactUs();
        $post->fullname                            = $request->fullname;
        $post->email                                = $request->email;
        $post->phone                                = $request->phone;
        $post->message                              = $request->message;
        $post->subject                              = $request->subject;

        $post->save();
        return back()->withInput()->with('response','Thanks for messaging us, we will contact you soon');

    }

    /**
     * @param Request $request
     * @return Application|RedirectResponse|Redirector
     */
    public function VerifyUserAccount(Request $request){

        $verify_code = $request->segment(3);

        $check = User::where('verify_code', $verify_code)->where('status',0)->get();
        if($check->count() > 0){
            $data = User::find($check[0]->id);

            if($check[0]->role === "Employer"){
                $data->status = 1;
            }
            $data->is_verified = 1;
            $data->update();

            return redirect('/account/login')->with('response','account verified');

        }else {
            return back()->withInput()->with('responses','Invalid code');
        }

    }


    public function StaticCategory(): array
    {
        return [
            1 => array(
                'name' => "Fashion designer",
                'icon' => "1.jpeg",
                'link' => "fashion-designer"
            ),
            2 => array(
                'name' => "Carpenter",
                'icon' => "2.jpeg",
                'link' => "carpentry-services"
            ),
            3 => array(
                'name' => "Hairstylist",
                'icon' => "3.jpeg",
                'link' => "hairstylist"
            ),
            4 => array(
                'name' => "Nail Technician",
                'icon' => "4.jpeg",
                'link' => "nail-technician"
            ),
            5 => array(
                'name' => "Driver",
                'icon' => "5.jpeg",
                'link' => "driver"
            ),
            6 => array(
                'name' => "Spa therapist",
                'icon' => "6.jpeg",
                'link' => "spa-therapist"
            ),
            7 => array(
                'name' => "Bricklayer",
                'icon' => "7.jpeg",
                'link' => "bricklayer"
            ),
            8 => array(
                'name' => "Plumbers",
                'icon' => "8.jpeg",
                'link' => "plumbing-services"
            ),
            9 => array(
                'name' => "Chef",
                'icon' => "9.jpeg",
                'link' => "chef"
            ),
            10 => array(
                'name' => "Technicians",
                'icon' => "10.jpeg",
                'link' => "technicians"
            ),
            11 => array(
                'name' => "Waiters/Waitress",
                'icon' => "11.jpeg",
                'link' => "waiters-waitress"
            ),
            12 => array(
                'name' => "Dispatch rider",
                'icon' => "12.jpeg",
                'link' => "dispatch-rider"
            )
        ];
    }


}


