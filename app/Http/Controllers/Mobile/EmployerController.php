<?php

namespace App\Http\Controllers\Mobile;

use App\Helpers\CommonHelpers;
use App\Helpers\Constants;
use App\Http\Resources\AssignedCandidate;
use App\Http\Resources\AssignedCandidateResource;
use App\Models\ArtisanAssignedSkills;
use App\Models\ArtisanGallery;
use App\Models\ArtisansAssignedSkills;
use App\Models\ArtisansAssignmentLogs;
use App\Models\ArtisanServices;
use App\Models\ArtisanSkill;
use App\Models\AwardsAndCertificates;
use App\Models\BusinessCategory;
use App\Models\Category;
use App\Models\ClientBankTransfers;
use App\Models\Countries;
use App\Models\CustomerRating;
use App\Models\Education;
use App\Models\EmployerJobs;
use App\Models\Experience;
use App\Models\FlutterwaveResponse;
use App\Models\HireMe;
use App\Models\Invoices;
use App\Models\JobAssignedSkills;
use App\Models\JobMerging;
use App\Models\Mobile\Notifications;
use App\Models\Payments;
use App\Models\SkillAssessment;
use App\Models\SkillAssessmentAverage;
use App\Models\SkillAssessmentForArtisan;
use App\Models\SkillAssessmentMerging;
use App\Models\States;
use App\Models\User;
use App\Utils\Utils;
use Flutterwave\Service\BankTransfer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Kreait\Firebase\Factory;
use Laravel\Reverb\Loggers\Log;
use MongoDB\Driver\Exception\Exception;

class EmployerController extends Controller
{

    /**
     * @OA\Post(
     *     path="/api/v1/employer/candidate/search",
     *     summary="Get Candidate's technical skills",
     *     tags={"Employer"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             required={"category","skill","location"},
     *             @OA\Property(
     *                 property="category",
     *                 description="Category",
     *                 type="string",
     *                 example="1"
     *             ),
     *             @OA\Property(
     *                 property="skill",
     *                 description="Skill",
     *                 type="string",
     *                 example="Corset"
     *             ),
     *             @OA\Property(
     *                 property="location",
     *                 description="Location",
     *                 type="string",
     *                 example="Ikeja"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Get Candidate's technical skills",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Candidate's technical skill not found",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent()
     *     )
     * )
     */

    public function searchCandidates(Request $request, Utils $utils)
    {
        /** SEO */
        $seo = CommonHelpers::seoTemplate("All Candidates");

            $category = $request->get("category");
            $skill = $request->get("skill");
            $location = $request->get("location");

        try {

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
                    ->where("users.business_category", $category)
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

            foreach ($artisan_services as $row){
                $row->cost = ArtisanServices::where('user_id', $row->id)->take(1)->value('cost');
                $row->title = ArtisanServices::where('user_id', $row->id)->take(1)->value('title');
                $row->rating = number_format(CommonHelpers::rating($row->identity), 1, '.', '');
            }
            return $utils->message("success", $artisan_services, 200);

        }catch (\Exception $exception){
            \Illuminate\Support\Facades\Log::error($exception->getMessage());
            return $utils->message("error", "Network Error. Please Try again later", 400);

        }

    }


    /**
     * @OA\Get (
     *     path="/api/v1/employer/candidates",
     *     summary="Get Candidates",
     *     tags={"Employer"},
     *      @OA\Response(
     *          response="200",
     *          description="Get Candidates",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="404",
     *          description="Candidates not found",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="500",
     *          description="Server error",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="422",
     *          description="Validation error",
     *          @OA\JsonContent()
     *      )
     * )
     */
    public function candidates(Request $request, Utils $utils)
    {
        $users = User::join('categories', 'users.business_category', '=', 'categories.id')
                    ->select(
                        'users.id',
                        'users.full_name',
                        'users.identity',
                        'users.city',
                        'users.availability',
                        'users.profile_image',
                        'categories.name as category_name'
                    )
                    ->where('users.role', 'Artisan')
                    ->orderByDesc('users.id')
                    ->paginate(20);
        $host = \Illuminate\Support\Facades\Request::getHost();
        // Map over each user to update the profile_imag
        $users->getCollection()->transform(function ($user) use ($host){
            $user->profile_image = $user->profile_image
                ?  "https://". $host . "/storage/" . ltrim($user->profile_image, '/')
                : null;
            return $user;
        });
        return $utils->message("success", $users, 200);

    }

    /**
     * @OA\Get (
     *     path="/api/v1/employer/payments",
     *     summary="Get Invoice",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *      @OA\Response(
     *          response="200",
     *          description="Get Candidate's technical skills",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="404",
     *          description="Candidate's technical skill not found",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="500",
     *          description="Server error",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="422",
     *          description="Validation error",
     *          @OA\JsonContent()
     *      )
     * )
     */
    public function payments(Request $request, Utils $utils)
    {

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 401);


        $paymentInvoices = DB::table('payments')
            ->join('employer_jobs', 'employer_jobs.payment_id', '=', 'payments.id') // Join invoices with employer_jobs
            ->join('users', 'employer_jobs.user_id', '=', 'users.id') // Join employer_jobs with users
            ->where('payments.user_id', $request->user()->id) // Filter invoices by the logged-in user
            ->orderBy("payments.id", "DESC")
            ->select(
                'payments.id',
                'payments.amount',
                'payments.payment_gateway as payment_gateway',
                'payments.created_at',
                'payments.transaction_id AS payment_identity',
                'employer_jobs.identity AS job_identity',
                'employer_jobs.job_title AS job_title',
                'users.profile_image AS logo'
            )
            ->get();
        return $utils->message("success", $paymentInvoices, 200);
    }

    /**
     * @OA\Get (
     *     path="/api/v1/employer/get-invoices",
     *     summary="Get Invoice",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *      @OA\Response(
     *          response="200",
     *          description="Get Candidate's technical skills",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="404",
     *          description="Candidate's technical skill not found",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="500",
     *          description="Server error",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="422",
     *          description="Validation error",
     *          @OA\JsonContent()
     *      )
     * )
     */

    public function invoices(Request $request, Utils $utils)
    {
        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 401);


        $paymentInvoices = DB::table('invoices')
            ->leftJoin('employer_jobs', 'invoices.job_id', '=', 'employer_jobs.id') // Join invoices with employer_jobs
            ->leftJoin('users', 'employer_jobs.user_id', '=', 'users.id') // Join employer_jobs with users
            ->leftJoin('payments', 'employer_jobs.payment_id', '=', 'payments.id') // Join employer_jobs with users
            ->where('invoices.user_id', $request->user()->id)
            ->orderBy("invoices.id", "DESC")
            ->select(
                'invoices.id',
                'invoices.status AS invoice_status',
                'invoices.amount',
                'payments.payment_gateway AS payment_gateway',
                'invoices.created_at',
                'invoices.identity AS invoice_identity',
                'employer_jobs.identity AS job_identity',
                'employer_jobs.job_title AS job_title',
                'users.profile_image AS image'
            )
            ->get();

        return $utils->message("Success", $paymentInvoices, 200);
    }


    /**
     * @OA\Get (
     *     path="/api/v1/employer/invoice",
     *     summary="Get Invoice",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="identity",
     *         in="query",
     *         required=true,
     *         @OA\Schema(
     *             type="string",
     *             description="ID of the job",
     *             example="30621730130358561730130358244957"
     *         )
     *     ),
     *      @OA\Response(
     *          response="200",
     *          description="Get Candidate's technical skills",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="404",
     *          description="Candidate's technical skill not found",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="500",
     *          description="Server error",
     *          @OA\JsonContent()
     *      ),
     *      @OA\Response(
     *          response="422",
     *          description="Validation error",
     *          @OA\JsonContent()
     *      )
     * )
     */

    public function invoice(Request $request, Utils $utils)
    {
        $request->validate([
            "identity" => "required"
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 401);

        if (!Invoices::where("identity", $request->get("identity"))->exists())
            return $utils->message("error", "Invoice not found", 404);


        $paymentInvoice = Invoices::with(['payments','users'])->where("identity", $request->get("identity"))->firstOrFail();

        return $utils->message("Success", $paymentInvoice, 200);
    }


    /**
     * @OA\Post(
     *     path="/api/v1/employer/candidate/technical-skills",
     *     summary="Get Candidate's technical skills",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *      @OA\RequestBody(
     *           required=true,
     *           @OA\MediaType(
     *               mediaType="application/json",
     *               @OA\Schema(
     *                   type="object",
     *                   required={"user_identity"},
     *                   @OA\Property(
     *                       property="user_identity",
     *                       description="ID of the Candidate",
     *                       type="string",
     *                       example="30621666369185401666369185596455"
     *                   )
     *               )
     *           )
     *       ),
     *     @OA\Response(
     *         response="200",
     *         description="Get Candidate's technical skills",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Candidate's technical skill not found",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="500",
     *         description="Server error",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="422",
     *         description="Validation error",
     *         @OA\JsonContent()
     *     )
     * )
     */

    public function technicalSkills(Request $request, Utils $utils)
    {
        $request->validate([
            "user_identity" => "required"
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 401);

        $user_id = User::where("identity", $request->get("user_identity"))->first()->id;

        $artisanSkills = ArtisansAssignedSkills::where("user_id", $user_id)->get();

        return $utils->message("Success", $artisanSkills, 200);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/employer/post-job-without-login",
     *     summary="Post Job without Login",
     *     tags={"Employer"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={
     *                     "job_title",
     *                     "email",
     *                     "job_description",
     *                     "job_type",
     *                     "categories",
     *                     "skill_level",
     *                     "academic_qualification",
     *                     "no_of_hiree",
     *                     "company_name",
     *                     "compensation",
     *                     "deadline",
     *                     "state",
     *                     "area",
     *                     "address",
     *                     "currency",
     *                     "accommodation_available",
     *                     "full_name",
     *                     "phone",
     *                     "commute_type"
     *                 },
     *                 @OA\Property(
     *                     property="job_title",
     *                     description="Job title",
     *                     type="string",
     *                     example="Corset Tailor"
     *                 ),
     *                 @OA\Property(
     *                     property="email",
     *                     description="Email address",
     *                     type="string",
     *                     example="employer@example.com"
     *                 ),
     *                 @OA\Property(
     *                     property="job_description",
     *                     description="Job description",
     *                     type="string",
     *                     example="Looking for experienced tailor..."
     *                 ),
     *                 @OA\Property(
     *                     property="job_type",
     *                     description="Job type",
     *                     type="string",
     *                     example="Full-time"
     *                 ),
     *                 @OA\Property(
     *                     property="categories",
     *                     description="Job categories",
     *                     type="string",
     *                     example="Tailoring, Fashion"
     *                 ),
     *                 @OA\Property(
     *                     property="skill_level",
     *                     description="Skill level required",
     *                     type="string",
     *                     example="Intermediate"
     *                 ),
     *                 @OA\Property(
     *                     property="academic_qualification",
     *                     description="Academic qualification",
     *                     type="string",
     *                     example="SSCE"
     *                 ),
     *                 @OA\Property(
     *                     property="no_of_hiree",
     *                     description="Number of hirees needed",
     *                     type="string",
     *                     example="3"
     *                 ),
     *                 @OA\Property(
     *                     property="company_name",
     *                     description="Company name",
     *                     type="string",
     *                     example="TailorPro Ltd"
     *                 ),
     *                 @OA\Property(
     *                     property="compensation",
     *                     description="Salary or compensation",
     *                     type="string",
     *                     example="Salary or Pay Per Job"
     *                 ),
     *                 @OA\Property(
     *                     property="deadline",
     *                     description="Application deadline (UNIX timestamp or ISO date)",
     *                     type="string",
     *                     example="2025-08-01"
     *                 ),
     *                 @OA\Property(
     *                     property="state",
     *                     description="State of the job location",
     *                     type="string",
     *                     example="Lagos"
     *                 ),
     *                 @OA\Property(
     *                     property="area",
     *                     description="Area of the job location",
     *                     type="string",
     *                     example="Ikeja"
     *                 ),
     *                 @OA\Property(
     *                     property="address",
     *                     description="Full address",
     *                     type="string",
     *                     example="No. 10, Jekas Street, Ikeja"
     *                 ),
     *                 @OA\Property(
     *                     property="currency",
     *                     description="Currency of payment",
     *                     type="string",
     *                     example="Naira"
     *                 ),
     *                 @OA\Property(
     *                     property="accommodation_available",
     *                     description="Accommodation availability",
     *                     type="string",
     *                     example="Yes"
     *                 ),
     *                 @OA\Property(
     *                     property="full_name",
     *                     description="Employer full name",
     *                     type="string",
     *                     example="Emmanuel Ikemba"
     *                 ),
     *                 @OA\Property(
     *                     property="phone",
     *                     description="Employer phone number",
     *                     type="string",
     *                     example="08012345678"
     *                 ),
     *                 @OA\Property(
     *                     property="country",
     *                     description="country",
     *                     type="integer",
     *                     example="161"
     *                 ),
     *                @OA\Property(
     *                     property="skills",
     *                     description="Selected skills",
     *                     type="array",
     *                     @OA\Items(
     *                        type="string",
     *                        example="Corset"
     *                      ),
     *                     example={"Corset", "Ready to wear"}
     *                  ),
     *                 @OA\Property(
     *                     property="commute_type",
     *                     description="Commute type",
     *                     type="string",
     *                     example="Remote"
     *                 ),
     *                 @OA\Property(
     *                     property="min_salary",
     *                     description="minimum salary",
     *                     type="string",
     *                     example="10000"
     *                 ),
     *                 @OA\Property(
     *                     property="max_salary",
     *                     description="max. salary",
     *                     type="string",
     *                     example="400000"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="200",
     *         description="Job posted successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response="404", description="Not found"),
     *     @OA\Response(response="500", description="Server error"),
     *     @OA\Response(response="422", description="Validation error")
     * )
     */

    public function postJobWithoutLogin(Request $request, Utils $utils)
    {
        $validated = $request->validate([
            "job_title" => "required|max:50",
            "email" => "required|email",
            "commute_type" => "required",
            "job_description" => "required",
            "job_type" => "required",
            "categories" => "required",
            "skill_level" => "required",
            "academic_qualification" => "required",
            "no_of_hiree" => "required",
            "company_name" => "required",
            "compensation" => "required",
            "min_salary" => "sometimes|string",
            "max_salary" => "sometimes|string",
            "deadline" => "required",
            "country" => "required",
            "state" => "required",
            "area" => "required",
            "address" => "required",
            "currency" => "required",
            "accommodation_available" => "required",
            "accommodation_for" => "sometimes",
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

                foreach ($request->get("skills") as $key => $skill){
                    $job_assigned_skills = new JobAssignedSkills();
                    $job_assigned_skills->job_id = $post_->id;
                    $job_assigned_skills->skills = $skill;
                    $job_assigned_skills->save();
                }

                return true;
            });
            return response()->json(["success" => "Job Posted Successfully."], 200);

        }catch (\Exception $exception){

            \Illuminate\Support\Facades\Log::info("info", ['message' => $exception->getMessage()]);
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
        return $utils->message("Success", $artisanSkills, 200);
    }

    public function addPaymentAndInvoice($request, $status, $package, $utils, $jobs,  $percentage, $amount, $vat, $total, $balance)
    {

        $amountWithVat = ($amount * Constants::$VAT) + $amount;
        $balWithVat = ($balance * Constants::$VAT) + $balance;


        $identity =  CommonHelpers::generateCramp("user");
        $invoice_number = $utils->generateInvoiceNumber(6);
        $invoice = new Invoices();
        $invoice->invoice_number = $invoice_number ;
        $invoice->user_id =  Auth::user()->id;
        $invoice->amount =   $amount;
        $invoice->vat = $vat;
        $invoice->bal_with_vat = (double) $balWithVat;
        $invoice->amount_with_vat = (double) $amountWithVat;
        $invoice->total_with_vat = (double) $amountWithVat + $balWithVat;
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




    /**
     * @OA\Post(
     *     path="/api/v1/employer/make-bank-transfer-paymente",
     *     summary="Verify Payment",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"identity"},
     *                 @OA\Property(
     *                     property="identity",
     *                     type="integer",
     *                     description="Unique identifier for the Invoice",
     *                     example=783827282929282
     *                 ),
     *                 @OA\Property(
     *                     property="trx_id",
     *                     type="string",
     *                     description="Transaction ID From flutterwave",
     *                     example=10.03
     *                 ),
     *                 @OA\Property(
     *                     property="bank",
     *                     type="string",
     *                     description="Bank Paid Into",
     *                     example=10.03
     *                 ),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Payment made Successfully.",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server Error",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User Not Found",
     *         @OA\JsonContent()
     *     )
     * )
     */
    public function verifyPayment(Request $request, Utils $utils)
    {

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id =  auth('sanctum')->user()->id;

        $user = User::find($user_id);


        $validator = Validator::make($request->all(), [
            'identity' => 'required|string|max:255',
            'trx_id' => 'required|email|unique:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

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
            $payment_id =  $utils->makePayment($user, $request, "card", "card", $res->data->amount);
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

    /**
     * @OA\Post(
     *     path="/api/v1/employer/bank-payment",
     *     summary="Generate Invoice",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"identity"},
     *                 @OA\Property(
     *                     property="identity",
     *                     type="integer",
     *                     description="Unique identifier for the Invoice",
     *                     example="30621728567384771728567384685354"
     *                 ),
     *                 @OA\Property(
     *                     property="amount",
     *                     type="double",
     *                     description="amount paid",
     *                     example="20.83"
     *                 ),
     *                 @OA\Property(
     *                     property="bank",
     *                     type="string",
     *                     description="Bank Paid Into",
     *                     example="Access Bank"
     *                 ),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Invoice Generated Successfully.",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server Error",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User Not Found",
     *         @OA\JsonContent()
     *     )
     * )
     */

    public function submitBankTransfer(Request $request, Utils $utils)
    {
        $request->validate([
            "identity" => "required",
            "amount" => "required",
            "bank" => "required"
        ]);


        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        if (!Invoices::where("identity", $request->get("identity"))->exists())
            return $utils->message("Error", "No Invoice Found", 400);

        $user_id =  auth('sanctum')->user()->id;

        $user = $request->user();

        $isPaymentMade = $utils->makePayment($user, $request, "Bank Transfer", "Bank Transfer");
        if ($isPaymentMade)
            return  $utils->message("success", "Your payment has been submit successfully. Wait for Admin approval", 200);

        return  $utils->message("error", "Internal Server Error", 500);


    }

    /**
     * @OA\Post(
     *     path="/api/v1/employer/generate-invoice",
     *     summary="Generate Invoice",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Payload for generating an invoice",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="identity",
     *                 type="string",
     *                 description="identity of the job",
     *                 example="306217289129891617289129890112"
     *             ),
     *             @OA\Property(
     *                 property="amount",
     *                 type="number",
     *                 format="double",
     *                 description="Amount to be invoiced",
     *                 example=148.5
     *             ),
     *             @OA\Property(
     *                 property="balance",
     *                 type="number",
     *                 format="double",
     *                 description="Remaining balance for the employer",
     *                 example=49.5
     *             ),
     *             @OA\Property(
     *                 property="currency",
     *                 type="string",
     *                 description="Currency of the transaction",
     *                 example="NGN"
     *             ),
     *             @OA\Property(
     *                 property="percentage",
     *                 type="integer",
     *                 description="Applicable percentage for the transaction",
     *                 example=75
     *             ),
     *             @OA\Property(
     *                 property="package",
     *                 type="string",
     *                 description="Package type selected by the employer",
     *                 example="Silver"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Invoice generated successfully.",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="message",
     *                 type="string",
     *                 example="Invoice generated successfully."
     *             ),
     *             @OA\Property(
     *                 property="invoice_id",
     *                 type="integer",
     *                 example=232343
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server Error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="error",
     *                 type="string",
     *                 example="An internal server error occurred."
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User Not Found",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="error",
     *                 type="string",
     *                 example="User not found."
     *             )
     *         )
     *     )
     * )
     */

    public function generateInvoice(Utils $utils, Request $request)
    {
        try {

            $request->validate([
                'amount' => 'required',
                'balance' => 'required',
                'package' => 'required',
                'percentage' => 'required',
                'identity' => 'required',
                'currency' => 'required'
            ]);

            if (!$request->user())
                return $utils->message("Error", "Unauthorized Access", 400);

            $user_id =  auth('sanctum')->user()->id;

            $jobId = $request->get("identity");
            if (!EmployerJobs::where('identity', '=', $jobId)->exists())
                return  $utils->message("error", "Job Not Found", 400);

            $jobs =  EmployerJobs::where('identity', $jobId)->firstOrFail();

            $percentage = $request->get("percentage");
            $package = $request->get("package");
            $amount = $request->get("amount");
            $balance = $request->get("balance");
            $vat = Constants::$VAT;
            $total = $balance + $amount;
            $payment = $utils->addPaymentAndInvoice($request, 0, $package, $utils, $jobs, $percentage, $amount, $vat, $total, $balance);
            return  $utils->message("success", $payment, 200);


        }catch (\Exception $exception){
            return  $utils->message("error", $exception->getMessage() , 200);

        }
    }


    /**
     * @OA\Post (
     *     path="/api/v1/search/jobs",
     *     summary="Search Jobs",
     *     tags={"default"},
     *     @OA\Parameter(
     *         name="category",
     *         in="query",
     *         description="category",
     *         example="1",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="skill",
     *         in="query",
     *         description="skills",
     *         example="corset",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="location",
     *         in="query",
     *         description="location",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response="201", description="Search Jobs"),
     *     @OA\Response(response="500", description="Server Error"),
     *     @OA\Response(response="404", description="User Not Found")
     * )
     */

    public function searchJobs(Request $request, Utils $utils)
    {

        $request->validate([
            "category" => "sometimes",
        ]);

        $category = $request->get("category");
        $skills = $request->get("skill");
        $location = $request->get("location");
        if(!empty($category) && !empty($skills) && !empty($location)){
            $job_by_category = EmployerJobs::leftJoin("job_assigned_skills", "employer_jobs.id", "=", "job_assigned_skills.job_id")
                ->where("job_assigned_skills.skills", 'like', '%'. $skills .'%')
                ->where("employer_jobs.city", 'like', '%'. $location .'%')
                ->where("employer_jobs.status", 1)
                ->orderBy("id", "DESC")->where("business_category_id", $category)
                ->paginate(20,$this->job_list_column());
//                ->appends(request()->query());
            $skills = ArtisanSkill::orderBy("id", "DESC")->where("category_id", $category)->get();
            $listed = ['employers_job' => $job_by_category, "skills" => $skills, "categories" => $category];

        }else if(!empty($category) && !empty($skills)){

            $job_by_category = EmployerJobs::leftJoin("job_assigned_skills", "employer_jobs.id", "=", "job_assigned_skills.job_id")
                ->where("job_assigned_skills.skills", 'like', '%'. $skills .'%')
                ->orderBy("created_at", "ASC")
                ->where("employer_jobs.status", 1)
                ->where("business_category_id", $category)
                ->paginate(20,$this->job_list_column());
//                ->appends(request()->query());
            $skills = ArtisanSkill::orderBy("id", "DESC")->where("category_id", $category)->get();
            $listed = ['employers_job' => $job_by_category, "skills" => $skills];

        }elseif(!empty($category)){
            $job_by_category = EmployerJobs::orderBy("id", "DESC")->where("business_category_id", $category)
                ->orderBy("created_at", "DESC")
                ->where("status", 1)
                ->paginate(20);
//                ->appends(request()->query());
            $skills = ArtisanSkill::orderBy("id", "DESC")->where("category_id", $category)->get();
            $listed = ['employers_job' => $job_by_category, "skills" => $skills];
        }else{

            $job_by_category = EmployerJobs::orderBy("id", "DESC")
                ->where("status", 1)
                ->paginate(20)
                ->appends(request()->query());
            $skills = ArtisanSkill::orderBy("id", "DESC")
                ->where("category_id", 0)->get();
            $listed = ['employers_job' => $job_by_category, "skills" => $skills];
        }

        return  $utils->message("success", $listed , 200);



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


    /**
     * @OA\Post(
     *     path="/api/v1/employer/rate-candidate",
     *     summary="Update Job Details",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"rating", "skills", "employer"},
     *                 @OA\Property(
     *                     property="rating",
     *                     type="array",
     *                     description="Array of Numbers representing ratings",
     *                     @OA\Items(type="integer"),
     *                     example={0, 3, 2}
     *                 ),
     *                 @OA\Property(
     *                     property="skills",
     *                     type="array",
     *                     description="Array of Numbers representing skills",
     *                     @OA\Items(type="integer"),
     *                     example={1, 2, 3}
     *                 ),
     *                 @OA\Property(
     *                     property="employer",
     *                     type="string",
     *                     description="ID of the employer",
     *                     example="98765"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Job details updated successfully", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="404", description="User Not Found", @OA\JsonContent())
     * )
     */

    public function rateCandidate(Request $request, Utils $utils)
    {

        $request->validate([
            "skill_id" => "required",
            "rating" => "required",
            "skills" => "required",
            "employer" => "required"
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id =  auth('sanctum')->user()->id;

        $skill_id = $request->post("skill_id");
        $rating = $request->post("rating");
        $skills = $request->post("skills");
        $employer_id = $request->post("employer") ? $request->post("employer") : $user_id;
        $total = 0;
        $no_of_employer = 0;

        foreach ($request->post("rating") as $key => $rating){
            SkillAssessmentForArtisan::create([
                "user_id" => $user_id,
                "employer_id" => $employer_id,
                "rating" => $rating,
                "skill_id" => $skill_id
            ]);

            $total_from_db = SkillAssessmentAverage::where("user_id", $user_id)
                ->where("skill_id", $skills[$key])
                ->value("total");
            $no_of_employer_from_db = SkillAssessmentAverage::where("user_id", $user_id)
                ->where("skill_id", $skills[$key])
                ->orderBy("created_at", "DESC")
                ->value("no_of_employers");

            (!empty($total_from_db)) ? $total_from_db = $total_from_db : $total_from_db = 0;
            $total = $total_from_db + $rating;
            (!empty($no_of_employer_from_db)) ? $no_of_employer_from_db = $no_of_employer_from_db : $no_of_employer_from_db = 0;
            $total = $total_from_db + $rating;
            $no_of_employer = $no_of_employer_from_db + 1;
            $average = $total/$no_of_employer * 10;

//            if(SkillAssessmentAverage::where("employer_id", $employer_id)->where("skill_id", $skills[$key])->count() <= 0){
            if(SkillAssessmentAverage::where("user_id", $user_id)->where("skill_id", $skills[$key])->count() <= 0){
                $skill_average = new SkillAssessmentAverage();
                $skill_average->user_id = $user_id;
                $skill_average->skill_id = $skills[$key];
                $skill_average->total = $total;
                $skill_average->employer_id = $employer_id;
                $skill_average->average = $average;
                $skill_average->no_of_employers = $no_of_employer;
                $skill_average->save();
            }else{
                SkillAssessmentAverage::where("user_id", $user_id)->where("skill_id", $skills[$key])->update([
                    "user_id" => $user_id,
                    "skill_id" => $skills[$key],
                    "total" => $total,
                    "average" => $average,
                    "no_of_employers" => $no_of_employer,
                ]);
            }
//            }

        }
        return  $utils->message("success","Rating submitted Successfully..." , 200);

    }

    /**
     * @OA\Post (
     *     path="/api/v1/employer/update-jobs",
     *     summary="Update Job Details",
     *     security={{"sanctum": {}}},
     *     tags={"Employer"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={
     *                     "identity", "job_title", "job_description", "company",
     *                     "hire_type", "no_of_positions", "category_id",
     *                     "gender", "experience", "level_of_education", "state", "city", "application_deadline",
     *                     "accommodation_available", "skills", "skill_level", "work_type",
     *                     "office_address", "currency", "country_id", "compensation_type"
     *                 },
     *                 @OA\Property(property="identity", type="string", example="306217289129893717289129890069"),
     *                 @OA\Property(property="job_title", type="string", example="Fashion Designer"),
     *                 @OA\Property(property="job_description", type="string", example="My Description"),
     *                 @OA\Property(property="company", type="string", example="My Company"),
     *                 @OA\Property(property="no_of_positions", type="string", example="4"),
     *                 @OA\Property(property="hire_type", type="string", example="Full-Time"),
     *                 @OA\Property(property="quantity", type="string", example="3"),
     *                 @OA\Property(property="category_id", type="string", example="1"),
     *                 @OA\Property(property="gender", type="string", example="1"),
     *                 @OA\Property(property="experience", type="string", example="5"),
     *                 @OA\Property(property="level_of_education", type="string", example="OND"),
     *                 @OA\Property(property="min_amount", type="string", example="10000"),
     *                 @OA\Property(property="max_amount", type="string", example="20000"),
     *                 @OA\Property(property="state", type="string", example="Lagos"),
     *                 @OA\Property(property="city", type="string", example="Ikeja"),
     *                 @OA\Property(property="application_deadline", type="string", format="date", example="2024-12-20"),
     *                 @OA\Property(property="accommodation_available", type="string", example="No"),
     *                 @OA\Property(property="accommodation_for", type="string", example="Male"),
     *                 @OA\Property(property="skill_level", type="string", example="Skilled"),
     *                 @OA\Property(property="work_type", type="string", example="Remote"),
     *                 @OA\Property(property="office_address", type="string", example="22 Ikeja street"),
     *                 @OA\Property(property="currency", type="string", example="N"),
     *                 @OA\Property(property="country_id", type="string", example="161"),
     *                 @OA\Property(property="compensation_type", type="string", example="Salary"),
     *                 @OA\Property(
     *                     property="skills",
     *                     type="array",
     *                     @OA\Items(type="string"),
     *                     example={"Java", "PHP", "Python"}
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Update Job Success", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function updateJob(Request $request, Utils $utils)
    {
        $request->validate([
            "identity" => "required",
            "job_title" => "required|string",
            "office_address" => "required|string",
            "job_description" => "required|string",
            "work_type" => "required|string",
            "company" => "required|string",
            "no_of_positions" => "required|string",
            "hire_type" => "required|string",
            "category_id" => "required|string",
            "gender" => "required|string",
            "experience" => "required|string",
            "level_of_education" => "required|string",
            "state" => "required|string",
            "city" => "required|string",
            "country_id" => "required|integer",
            "accommodation_available" => "required|string",
            "compensation_type" => "required|string",
            "application_deadline" => "required|string"
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $job_id = $request->get("identity");

        if(!EmployerJobs::where("identity", $job_id)->exists())
            return  $utils->message("error", "Job Not Found" , 404);

        $state = States::where('id',$request->state)->value('name');
        $url = CommonHelpers::create_unique_slug($request->job_title,"employer_jobs","url");

        $category_name = BusinessCategory::where('id', $request->job_category)->value('title');


        $post_ = EmployerJobs::where("identity", $request->get("identity"))->first();
        $post_->job_title = $request->job_title;
        $post_->url = $url;
        $post_->work_type = $request->work_type;
        $post_->compensation_type = $request->compensation_type;
        $post_->country = $request->country_id;
        $post_->office_address = $request->office_address;
        $post_->job_description = $request->job_description;
        $post_->industry = $request->company;
        $post_->position = $request->no_of_positions;
        $post_->hire_type = $request->hire_type;
        $post_->quantity = $request->no_of_positions;
        $post_->business_category_name = $category_name;
        $post_->business_category_id = $request->category_id;
        $post_->gender = $request->gender;
        $post_->experience = $request->experience;
        $post_->it_skills = $request->skill_level;
        $post_->level_of_education = $request->career_level;
        if ($request->compensation_type == "salary" || $request->compensation_type == "Salary"){
            $post_->basic_salary =  "₦".number_format($request->min_amount)." - ₦".number_format($request->max_amount) ?? null;
        }else{
            $post_->basic_salary = null;
        }
        $post_->allowances = $request->allowances ?? null;
        $post_->state = $state;
        $post_->city = $request->city;
        $post_->level_of_education = $request->level_of_education;
        $post_->accommodation_available = $request->accommodation_available;
        $post_->accommodation_for = $request->accommodation_for;
        $post_->update();

        if($post_->id) {

            $skills =  $request->get("skills");
            foreach ($skills as $key => $skill) {
                if (!JobAssignedSkills::where("job_id", $post_->id)->where("skills", $skill)->exists()) {
                    $jobAssignedSkills = new JobAssignedSkills();
                    $jobAssignedSkills->job_id = $post_->id;
                    $jobAssignedSkills->skills = $skill;
                    $jobAssignedSkills->save();
                }
            }
            return  $utils->message("success",  'Job Updated Successfully' , 200);

        }else {
            return  $utils->message("error","Internal Error Occurred" , 500);

        }
    }

    /**
     * @OA\Post  (
     *     path="/api/v1/employer/get-job-details",
     *     summary="Get Job Details",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"identity"},
     *                 @OA\Property(
     *                     property="identity",
     *                     type="string",
     *                     description="ID of the job",
     *                     example="art_job_1713275655513kiupUe1VO"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="200",
     *         description="Get Job Details",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent())
     * )
     */

    public function getJob(Request $request, Utils $utils)
    {
        $request->validate([
            "identity" => "required|string",
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id =  auth('sanctum')->user()->id;
        $job_id = $request->get("identity");
        $jobs = EmployerJobs::with(["jobAssignedSkills", "users"])->where('identity', $job_id)->get();
        return  $utils->message("success", $jobs , 200);
    }

    /**
     * @OA\Post  (
     *     path="/api/v1/employer/get-no-of-candidates",
     *     summary="Get Job Details",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"job_id"},
     *                 @OA\Property(
     *                     property="job_id",
     *                     type="string",
     *                     description="ID of the job",
     *                     example="306217289129891617289129890112"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="200",
     *         description="Get Job Details",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent())
     * )
     */

    public function getNumberOfCandidates(Request $request, Utils $utils)
    {

        $request->validate([
            "job_id" => "required|string",
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id =  auth('sanctum')->user()->id;
        $job_id = $request->get("job_id");
        $jobs = EmployerJobs::where('identity',$job_id)->where("user_id", $user_id)->select("position as no_of_candidate")->get();
        return  $utils->message("success", $jobs , 200);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/employer/accept-candidate",
     *     summary="Accept Candidates",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"job_merging_identity", "candidate_identity", "remark", "ratting", "skill_id"},
     *                 @OA\Property(
     *                     property="employer_job_identity",
     *                     type="string",
     *                     description="ID of the job",
     *                     example="306217289129899717289129890408"
     *                 ),
     *                 @OA\Property(
     *                     property="candidate_identity",
     *                     type="string",
     *                     description="identity of the Candidate",
     *                     example="30621666369185551666369185607382"
     *                 ),
     *                 @OA\Property(
     *                     property="remark",
     *                     type="string",
     *                     description="Remark for the candidate",
     *                     example="I love his handwork"
     *                 ),
     *                  @OA\Property(
     *                      property="ratting",
     *                      type="array",
     *                      description="Ratings of the Candidate",
     *                      example={1, 3, 5},
     *                      @OA\Items(
     *                          type="string"
     *                      )
     *                  ),
     *                  @OA\Property(
     *                      property="skill_id",
     *                      type="array",
     *                      description="Id of the skills",
     *                      example={7, 5, 2},
     *                      @OA\Items(
     *                          type="string"
     *                      )
     *                  )
     *              )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Candidate Accepted", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function acceptCandidate(Request $request, Utils $utils){

        $request->validate([
            "employer_job_identity" => "required",
            "ratting" => "required",
            "ratting.*" => "required",
            'candidate_identity' => 'required',
            'remark' => 'required'
        ],[
            "candidate_identity.required" => "Candidate id is required",
            "ratting.required" => "Rate this candidate on different skills",
            "remark.required" => "Fill out the review"
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 401);

        $employer_id = $utils->getUserId($request->user());
        $name = $request->user()->full_name;
        $email = $request->user()->email;
        $remark = $request->get("remark");
        $candidate_identity = $request->get("candidate_identity");
        $skill_ids =  $request->get("skill_id");
        $ratings = $request->get("ratting");

        try {
            DB::transaction(function () use ($request, $skill_ids, $ratings, $utils, $employer_id, $name, $email, $remark, $candidate_identity) {
                $job = EmployerJobs::where("identity", $request->get("employer_job_identity"))->first();
                $user_id = User::where('identity', $candidate_identity)->value('id');
                $job_merging = JobMerging::where("job_id", $job->id)->where("user_id", $user_id)->firstOrFail();
//                $job_merging_id = $job->id;
//                $user_id = $job_merging->user_id;
                $utils->createCustomerRating($name, $email, $remark, $candidate_identity);
                $rating = $request->get('ratting');
                if (!is_null($ratings) && count($ratings) > 0){
                    foreach ($ratings as $key => $rating) {
                        $utils->rateArtisan($user_id, $employer_id, $skill_ids[$key], $rating, $key, $skill_ids);
                    }
                }
                \Illuminate\Support\Facades\Log::info("data", ["job_id" => $job->id, "user_id" => $user_id]);
                $year = date("Y");
                $month = date("M");
                $utils->updateJobMergingTable($job->id, $user_id, 5);
                $company_name = User::where("id", $employer_id)->value("company_name");
                User::where("id", $user_id)->update(["availability" => "Hired", "hired" => 1, "hired_date" => Carbon::now()]);
                $post = User::where("id", $user_id)->update(["availability" => "ACTIVELY SEARCHING"]);
                $job_id = EmployerJobs::where("id", $job->id)->value("id");
                $utils->candidateAssessmentLog($user_id, $job_id, $employer_id, $job_merging->id, 5);
//
//                $job_title = EmployerJobs::where("id", $job_merging->job_id)->value("job_title");
//                Experience::create(["user_id" => $user_id, "company_name" => $company_name, "start_year" => $month . ', '. $year, "year_end" => 'present', "job_title" => $job_title]);


            });
            return  $utils->message("success", "Candidate Assigned Successfully..." , 200);

        } catch (\Exception $e) {
            return  $utils->message("error", $e->getMessage() , 400);
        }

    }



    /**
     * @OA\Post(
     *     path="/api/v1/employer/reject-candidate",
     *     summary="Accept Candidates",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"job_merging_identity", "candidate_identity", "remark", "ratting", "skill_id"},
     *                 @OA\Property(
     *                     property="job_merging_identity",
     *                     type="string",
     *                     description="ID of the job merged",
     *                     example="art_merge_1720167505943OwJ5YI4QQXyypjQG8UtT"
     *                 ),
     *                 @OA\Property(
     *                     property="candidate_identity",
     *                     type="string",
     *                     description="identity of the Candidate",
     *                     example="30621666369185551666369185607382"
     *                 ),
     *                 @OA\Property(
     *                     property="remark",
     *                     type="string",
     *                     description="Remark for the candidate",
     *                     example="I love his handwork"
     *                 ),
     *                  @OA\Property(
     *                      property="ratting",
     *                      type="array",
     *                      description="Ratings of the Candidate",
     *                      example={1, 3, 5},
     *                      @OA\Items(
     *                          type="string"
     *                      )
     *                  ),
     *                  @OA\Property(
     *                      property="skill_id",
     *                      type="array",
     *                      description="Id of the skills",
     *                      example={7, 5, 2},
     *                      @OA\Items(
     *                          type="string"
     *                      )
     *                  )
     *              )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Candidate Rejected", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */
    public function rejectCandidate(Request $request, Utils $utils)
    {

        $request->validate([
            "job_merging_identity" => "required",
            "ratting" => "required",
            "skill_id" => "required",
            "ratting.*" => "required",
            "skill_id.*" => "required",
            'remark' => 'required'
        ],[
            "candidate_identity.required" => "Candidate id is required",
            "ratting.required" => "Rate this candidate on different skills",
            "remark.required" => "Fill out the review"
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 401);

        $employer_id = $request->user()->id;
        $remark = $request->get("remark");
        $skill_ids =  $request->get("skill_id");
        $ratings = $request->get('ratting');
        $job_merging_identity = $request->get("job_merging_identity");

        if (!JobMerging::where("identity", $job_merging_identity)->exists())
            return  $utils->message("error", "Job Merging Not Found" , 400);

        try {

            DB::transaction(function () use ( $job_merging_identity, $request, $utils, $employer_id, $ratings, $remark, $skill_ids) {

                $job_merging = JobMerging::where("identity", $job_merging_identity)->first();
                $fullName = User::where("id", $employer_id)->value("full_name");
                $email = User::where("id", $employer_id)->value("email");
                $user = User::find($job_merging->user_id);
                if (!empty($request->get("remark"))){
                    $customerRating = new CustomerRating();
                    $customerRating->fullname = $fullName;
                    $customerRating->email = $email;
                    $customerRating->review = $remark;
                    $customerRating->approved = 0;
                    $customerRating->user_id = $user->id;
                    $customerRating->save();
                }
                if (Auth::user()->role == "Employer"){

                    if (!is_null($ratings) > 0){
                        foreach ($ratings as $key => $rating) {
                            $utils->rateArtisan($job_merging->user_id, $employer_id, $skill_ids[$key], $rating, $key, $skill_ids);
                        }
                    }
                }

                $company_name = User::where("id", $employer_id)->value("company_name");
                JobMerging::where("id", $job_merging->id)->update(["approved" => 2]);
                User::where("id", $job_merging->user_id)->update(["availability" => "ACTIVELY SEARCHING"]);

                $utils->candidateAssessmentLog($job_merging->user_id, $job_merging->job_id, $employer_id,  $job_merging->id, 2);

            });
            return  $utils->message("success", "Candidate Rejected Successfully..." , 200);

        } catch (\Exception $e) {
            return  $utils->message("error", $e->getMessage() , 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/v1/employer/reject-candidate-without-interview",
     *     summary="Accept Candidates",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"job_merging_identity", "candidate_identity", "remark"},
     *                 @OA\Property(
     *                     property="job_merging_identity",
     *                     type="string",
     *                     description="ID of the job",
     *                     example="art_merge_1720167505943OwJ5YI4QQXyypjQG8UtT"
     *                 ),
     *                 @OA\Property(
     *                     property="candidate_identity",
     *                     type="string",
     *                     description="identity of the Candidate",
     *                     example="30621666369185551666369185607382"
     *                 ),
     *                 @OA\Property(
     *                     property="remark",
     *                     type="string",
     *                     description="Remark for the candidate",
     *                     example="I love his handwork"
     *                 )
     *              )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Candidate Rejected", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */
    public function rejectCandidateWithoutInterview(Request $request, Utils $utils)
    {
        $request->validate([
            "job_merging_identity" => "required",
            'candidate_identity' => 'required',
            'remark' => 'required'
        ],[
            "candidate_identity.required" => "Candidate identity is required",
            "remark.required" => "Fill out the review"
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 401);

        $employer_id = $utils->getUserId($request->user());
        $name = $request->user()->full_name;
        $email = $request->user()->email;
        $remark = $request->get("remark");
        $candidate_identity = $request->get("candidate_identity");
        $skill_ids =  $request->get("skill_id");
        $ratings = $request->get("ratting");

        try {
            DB::transaction(function () use ($request, $skill_ids, $ratings, $utils, $employer_id, $name, $email, $remark, $candidate_identity) {

                $job_merging = JobMerging::where("identity", $request->get("job_merging_identity"))->firstOrFail();
                $job_merging_id = $job_merging->id;
                $user_id = $job_merging->user_id;
                $utils->createCustomerRating($name, $email, $remark, $candidate_identity);
                $rating = $request->get('ratting');
                $ratings = $request->get("ratting");
                if (!is_null($ratings) && count($ratings) > 0){
                    foreach ($ratings as $key => $rating) {
                        $utils->rateArtisan($user_id, $employer_id, $skill_ids[$key], $rating, $key, $skill_ids);
                    }
                }

                $utils->updateJobMergingTable($job_merging_id, $user_id, 2);
                $company_name = User::where("id", $employer_id)->value("company_name");
                Experience::where("user_id", $user_id)->where("title", $company_name)->delete();
                $post = User::where("id", $user_id)->update(["availability" => "ACTIVELY SEARCHING"]);
                $job_id = EmployerJobs::where("id", $job_merging->job_id)->value("id");
                $utils->candidateAssessmentLog($user_id, $job_id, $employer_id, $job_merging_id, 2);
            });
            return  $utils->message("success", "Candidate Rejected Successfully..." , 200);

        } catch (\Exception $e) {
            return  $utils->message("error", $e->getMessage() , 400);
        }
    }


    /**
     * @OA\Post  (
     *     path="/api/v1/employer/get-user-tech-skill",
     *     summary="Get Assigned Candidates",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"applicant_id"},
     *                 @OA\Property(
     *                     property="applicant_id",
     *                     type="string",
     *                     description="ID of the job applicant",
     *                     example="30621721037030961721037030830278"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Get Assigned Candidates", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function getUserTechSkills(Request $request, Utils $utils)
    {
        $request->validate([
            "applicant_id" => "required"
        ]);
        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $identity =  $request->get("applicant_id");

        $user_id = User::where("identity", $identity)->value("id");
        $artisanSkills =  ArtisansAssignedSkills::where("user_id", $user_id)->get(["id", "skills"]);

        return  $utils->message("success", $artisanSkills , 200);

    }


    /**
     * @OA\Get(
     *     path="/api/v1/employer/assigned-applicants",
     *     summary="Get Assigned Candidates",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="job_id",
     *         in="query",
     *         description="id of the Job",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Get Assigned Candidates",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Function Not Found",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="error", type="string", example="Resource not found")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server Error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="error", type="string", example="An internal server error occurred")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="error", type="string", example="Validation failed")
     *         )
     *     )
     * )
     */


    public function assignedCandidates(Request $request, Utils $utils){

        $request->validate([
            "job_id" => "required"
        ]);

        try {

            if (!$request->user())
                return $utils->message("Error", "Unauthorized Access", 401);

            $id = $utils->getUserId($request->user());
            $host = \Illuminate\Support\Facades\Request::getHost();

            $job_id = $request->get("job_id");
            $baseUrl =  "http://". $host . "/storage/";
            $service = JobMerging::with(['users' => function ($query) use ($baseUrl, $host) {
                $query->select(
                    'id',
                    'full_name',
                    'availability',
                    'phone',
                    'work_experience',
                    'identity',
                    'role',
                    DB::raw("IFNULL(CONCAT('$baseUrl', profile_image), 'http://$host/image/man.jpg') AS profile_image")
                );
            }])
                ->where("job_id", $job_id)
                ->where("employer_id", $id)
                ->where("approved", ">", 0)
                ->where("approved", "!=", 2)
                ->get();

            return $utils->message("success", $service, 200);
        }catch (\Exception $exception){
            return $utils->message("success", $exception->getMessage(), 200);

        }
    }

    /**
     * @OA\Post (
     *     path="/api/v1/assign-applicants",
     *     summary="Get Assigned Candidates",
     *     @OA\RequestBody(
     *         required=true,
     *         description="Request payload to retrieve assigned candidates",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="job_id",
     *                 type="string",
     *                 description="The ID of the job for which candidates are assigned",
     *                 example="97"
     *             ),
     *             @OA\Property(
     *                 property="user_id",
     *                 type="string",
     *                 description="The ID of the Candidate",
     *                 example="3071"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Successfully retrieved assigned candidates",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="candidate_id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="John Doe"),
     *                     @OA\Property(property="rating", type="integer", example=5),
     *                     @OA\Property(property="availability", type="string", example="Full-time")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Function not found",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Resource not found")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="An internal server error occurred")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="errors", type="array",
     *                 @OA\Items(type="string", example="The job_id field is required.")
     *             )
     *         )
     *     )
     * )
     */

    public function approveCandidate(Request $request, Utils $utils){

        $request->validate([
            "user_id" => "required",
            "job_id" => "required"
        ]);

        try {

            $isApproved = JobMerging::where("employer_id", $request->get("user_id"))
                ->where("job_id", $request->get("job_id"))
                ->update(["approved" => 1]);
            return $utils->message("success", "Candidate Approved successfully", 200);

        }catch (\Exception $exception){
            return $utils->message("success", $exception->getMessage(), 200);

        }
    }



    /**
     * @OA\Post(
     *     path="/api/v1/employer/card-payment",
     *     summary="Payment by card",
     *      security={{"sanctum": {}}},
     *     tags={"Employer"},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Payment details",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="trx_id",
     *                 type="string",
     *                 description="Transaction id",
     *                 example="34344282725"
     *             ),
     *             @OA\Property(
     *                 property="identity",
     *                 type="string",
     *                 description="Invoice ID",
     *                 example="30621734002302501734002302167501"
     *             ),
     *             @OA\Property(
     *                 property="no_of_candidate",
     *                 type="string",
     *                 description="No of Candidates",
     *                 example="1"
     *             ),
     *             @OA\Property(
     *                 property="package",
     *                 type="string",
     *                 description="Select Package",
     *                 example="Silver"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="201",
     *         description="Payment by Card",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Function not Found",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="500",
     *         description="Server Error",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="422",
     *         description="Validation Error",
     *         @OA\JsonContent()
     *     )
     * )
     */

    public function cardPayment(Request $request, Utils $utils)
    {


        $validator = Validator::make($request->all(), [
            'trx_id' => 'required|string|max:255',
            'identity' => 'required',
            'package' => 'required',
            'no_of_candidate' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed!',
                'errors' => $validator->errors(),
            ], 422);
        }

        if (!$request->user())
            return $utils->message("Success", "Unauthorized Access", 400);

        $user = $request->user();
        $user_id =  auth('sanctum')->user()->id;

        if (User::where("id",$user_id)->exists()){

            $transactionId = $request->get("trx_id");
            $identity = $request->get("identity");

            $res = $utils->verifyPayment($transactionId);
            $current_date = $date = date('Y-m-d h:m:s');
            if ($res->status == "success"){
                $invoice_id = Invoices::where("identity", $identity)->first()->id;
                $payment =  $utils->makePayment($user, $request, "card", "card");
                Invoices::where("identity", $identity)->update(["payment_id" =>  $payment["id"]]);
                if (is_numeric($payment["id"])){
                    $flw_response = new FlutterwaveResponse();
                    $flw_response->status = $res->status;
                    $flw_response->invoice_id = $invoice_id;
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
                    $flw_response->customer_phone = $user->phone;
                    $flw_response->customer_name = $res->data->customer->name;
                    $flw_response->save();
                }else{
                    return  $utils->message("error", "Internal Server Error", 400);

                }

                return  $utils->message("Success", $payment, 200);

            }else{
                return  $utils->message("Error", "Invalid TRX REF", 400);

            }

        }else{
            return  $utils->message("Error", "User Not Found", 404);

        }


    }

    /**
     * @OA\Post(
     *     path="/api/v1/employer/post-a-job",
     *     summary="Post A Job",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={
     *                     "job_title", "work_type", "job_description",
     *                     "industry", "position", "hire_type",
     *                     "business_category_id", "gender", "experience", "level_of_education",
     *                     "skill_level", "state", "city",
     *                     "application_deadline", "office_address",
     *                     "accommodation_available", "accommodation_for",
     *                     "category", "artisan_skills"
     *                 },
     *                 @OA\Property(property="job_title", example = "Mobile App Developer",  type="string", description="Job Title"),
     *                 @OA\Property(property="company_name", example = "ArtisanOGA",  type="string", description="Company Name"),
     *                 @OA\Property(property="category", example = "Fashion",  type="string", description="category"),
     *                 @OA\Property(property="work_type",example = "Hybrid",  type="string", description="Work Type (Hybrid, Remote, Onsite)"),
     *                 @OA\Property(property="job_description", example = "He must be a graduate", type="string", description="Job Description"),
     *                 @OA\Property(property="industry",example = "Human Resource",  type="string", description="Industry (Company Name)"),
     *                 @OA\Property(property="position", example = "3", type="string", description="No of Job Applicatins"),
     *                 @OA\Property(property="hire_type",example = "Contract",  type="string", description="Hire Type (Contract, Full Time, Part Time, Temporary)"),
     *                 @OA\Property(property="business_category_id", example = "1", type="integer", description="Business Category ID"),
     *                 @OA\Property(property="gender",example = "Male",  type="string", description="Gender (Male or Female)"),
     *                 @OA\Property(property="experience", example = "2", type="integer", description="Years of Experience"),
     *                 @OA\Property(property="level_of_education", example = "FLSC", type="string", description="Level of Education (FLSC, WAECE, HND, DEGREE)"),
     *                 @OA\Property(property="skill_level",example = "skilled",  type="string", description="Skill Level (Graduate/Internship Training,  Skilled, Semi-skilled)"),
     *                 @OA\Property(property="min_amount", example = "10000", type="integer", description="Minimum Salary Amount"),
     *                 @OA\Property(property="max_amount", example = "20000", type="integer", description="Maximum Salary Amount"),
     *                 @OA\Property(property="state", example = "Lagoa", type="string", description="State"),
     *                 @OA\Property(property="city", example = "Agege", type="string", description="City"),
     *                 @OA\Property(property="application_deadline",example = "2024-11-31",  type="string", description="Application Deadline (YYYY-MM-DD)"),
     *                 @OA\Property(property="office_address",example = "My address",  type="string", description="Office Address"),
     *                 @OA\Property(property="accommodation_available", example = "Yes", type="string", description="Accommodation Available (Yes or No)"),
     *                 @OA\Property(property="accommodation_for",example = "",  type="string", description="Accommodation For (Male, Female, Both)"),
     *                 @OA\Property(property="currency", example = "N", type="string", description="Currency (₦, $)"),
     *                 @OA\Property(property="compensation_type",example="Salrary",  type="string", description="Compensation Type (Salary or Pay per job)", nullable=true),
     *                 @OA\Property(property="country", example="161", type="string", description="Country"),
     *                 @OA\Property(property="artisan_skills", example="Fashion Designer, corset", type="string", description="Artisan Skills"),
     *                 @OA\Property(property="commute_type", example="Remote", type="string", description="Commute Type (Onsite, Remote, Hybrid)", nullable=true)
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Job Posted successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function PostAJob(Request $request, Utils $utils)
    {


        $request->validate([
            "job_title" => "required",
            "job_description" => "required",
            "industry" => "required",
            "position" => "required",
            "work_type" => "required",
            "hire_type" => "required",
            "business_category_id" => "required",
            "gender" => "required",
            "experience" => "required",
            "level_of_education" => "required",
            "skill_level" => "required",
            "state" => "required",
            "city" =>"required",
            "application_deadline" => "required",
            "office_address" => "required",
            "currency" => "required",
            "accommodation_available" => "required",
            "accommodation_for" => "required_if:accommodation_available,==,Yes",
            "commute_type" => "required",
            "country" => "required",
            "artisan_skills" => "required"
        ]);



        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id =  auth('sanctum')->user()->id;
        $phone =  auth('sanctum')->user()->phone;
        $email =  auth('sanctum')->user()->email;

        $job_title =  $request->job_title;
        $category_name = BusinessCategory::where('id', $request->get("job_category"))->value('title');
        $state = States::where('id',$request->state)->value('name');
        $url = CommonHelpers::create_unique_slug($request->job_title,"employer_jobs","url");
        $currency = $request->currency;

        $identity = CommonHelpers::generateCramp("post");
        $user = User::where("id", $user_id)->firstOrFail();
        $description =  $request->job_description;

        $post_ = new EmployerJobs();
        $post_->user_id = $user->id;
        $post_->identity = $identity;
        $post_->work_type = $request->work_type;
        $post_->job_title = $job_title;
        $post_->job_status = "Recent";
        $post_->url = $url;
        $post_->job_description = $description;
        $post_->firstname = $user->full_name;
        $post_->email = $email;
        $post_->phone = $phone;
        $post_->industry = $request->industry;
        $post_->position = $request->position;
        $post_->hire_type = $request->hire_type;
        $post_->quantity = $request->no_of_applicant;
        $post_->business_category_name = $category_name;
        $post_->business_category_id = $request->business_category_id;
        $post_->age_range = $request->age_range;
        $post_->min_salary = $request->min_amount ?? null;
        $post_->max_salary = $request->max_amount ?? null;
        $post_->gender = $request->gender;
        $post_->experience = $request->experience;
        $post_->level_of_education = $request->level_of_education;
        $post_->it_skills = $request->skill_level;
        $post_->basic_salary =  $currency. "".number_format($request->min_amount)." - ". $currency ."".number_format($request->max_amount) ?? null;
        $post_->allowances = $request->allowances ?? null;
        $post_->state = $request->state;
        $post_->city = $request->city;
        $post_->status = 0;
        $post_->application_deadline = $request->application_deadline;
        $post_->office_address = $request->office_address;
        $post_->accommodation_available = $request->accommodation_available;
        $post_->accommodation_for = $request->accommodation_for;
        $post_->compensation_type = $request->compensation_type;
        $post_->country = $request->country;
        $post_->recruiter_id = 1;
        $post_->featured = 0;
        $post_->hired_count = 0;
        $post_->commute_type = $request->commute_type;
        $post_->save();

        $to_name = "Recruitment Teams";
        $to_email = "artisanogaltd@gmail.com";
        $details = [
            "full_name" => $user->full_name,
            "job" => EmployerJobs::where("id", $post_->id)->value("job_title"),
            "company_name" => $user->company_name
        ];

        $items = explode(',', $request->get("artisan_skills"));

//
//        $credentialPath = storage_path("credentials.json");
//        $factory = (new Factory())->withServiceAccount($credentialPath);
//        $messaging = $factory->createMessaging();
//
//
//         $artisanSkill =  ArtisanAssignedSkills::where("user_id", $user_id)->get();
//         $i = 1;
//         foreach ($artisanSkill as $skill) {
//             if (in_array($skill->skills, $items)) {
//                 $i+=1;
//                 \Illuminate\Support\Facades\Log::info("message", ["id" => "i is ". $i+=1]);
//             }
//
//         }
//        \Illuminate\Support\Facades\Log::info("message", ["id" => "actual i is ". $i+=1]);
//
//         ArtisanAssignedSkills::where("skills", )->limit(10)->get();
//        $deviceToken = "";
//        $title = "Artisanoga - New Job Alert";
//        $message =  $job_title . " was posted";
//
//        $firebaseNotificationController = new FirebaseNotificationController($messaging);
//        if ($i == 10)
//            $response = $firebaseNotificationController->sendPushNotification($deviceToken, $title, $message);
//
        Notifications::create([
            "title" => "Artisanoga - New Job Alert",
            "body" => $job_title . " Just posted",
            "job_identity" => $identity,
            "user_id" => $user_id,
        ]);
        foreach ($items as $item) {
            $job_assigned_skills = new JobAssignedSkills();
            $job_assigned_skills->job_id = $post_->id;
            $job_assigned_skills->skills = $item;
            $job_assigned_skills->save();
        }

        return  $utils->message("Job Posted Successfully.", $post_, 200);

    }
    /**
     * @OA\Post  (
     *     path="/api/v1/employer/update-profile",
     *     summary="Update the profile of the Employer",
     *     security={{"sanctum": {}}},
     *     tags={"Employer"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"full_name", "business_name", "street_address", "city", "state"},
     *                 @OA\Property(
     *                     property="identity",
     *                     description="Identity",
     *                     type="string",
     *                     example="30621666369185931666369185333314"
     *                 ),
     *                 @OA\Property(
     *                     property="full_name",
     *                     description="Full name",
     *                     type="string",
     *                     example="John Doe"
     *                 ),
     *                 @OA\Property(
     *                     property="business_name",
     *                     description="Business name",
     *                     type="string",
     *                     example="Tech Solutions"
     *                 ),
     *                 @OA\Property(
     *                     property="street_address",
     *                     description="Street address",
     *                     type="string",
     *                     example="123 Main Street"
     *                 ),
     *                 @OA\Property(
     *                     property="city",
     *                     description="City",
     *                     type="string",
     *                     example="Lagos"
     *                 ),
     *                 @OA\Property(
     *                     property="state",
     *                     description="State",
     *                     type="string",
     *                     example="lagos"
     *                 ),
     *                 @OA\Property(
     *                     property="phone",
     *                     description="Phone number",
     *                     type="string",
     *                     example="+2348001234567"
     *                 ),
     *                 @OA\Property(
     *                     property="country",
     *                     description="Country",
     *                     type="string",
     *                     example="161"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Profile Updated Successfully.", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     * )
     */

    public function updateProfile(Request $request, Utils $utils){

        $request->validate([
            "identity" => "required",
            "full_name" => "required",
            "business_name" => "required",
            "street_address" => "required",
            "city" => "required",
            "state" => "required",
            "country" => "required",
//            'logos' => 'sometimes|file|mimes:jpg,png|max:6144',

        ]);


        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $id =  auth('sanctum')->user()->id;


        $logos = '';
        if ($request->has("logo")){
            $user = User::find($id);
            $utils->deleteFile($user->profile_image);
            $ext = $request->file('logo')->extension();
            $imageName = 'logos/image_' . time() . '.' . $ext;
            $logos =  $utils->uploadFile($imageName, $request->file("logo"));
        }


        $state = $request->get("state");
        $id = $request->get("identity");


        $post = User::where("identity", $id)->first();
        $post->full_name = $request->get("full_name");
        $post->website_address = $request->get("website_address");
        $post->phone = $request->get("phone");
        $post->business_name = $request->get("business_name");
        $post->street_address = $request->get("street_address");
        $post->country = $request->get("country");
        $post->city = $request->get("city");
        if ($request->has("logo"))
            $post->profile_image = $logos["file_path"];
        $post->state = $state;
        $post->update();

        return $utils->message("Success", "Profile Updated successfully.", 200);

    }

    /**
     * @OA\Get(
     *     path="/api/v1/employer/get-all-jobs",
     *     summary="Get all Job Posted",
     *      tags={"Employer"},
     *      security={{"sanctum": {}}},
     *     @OA\Response(
     *         response="200",
     *         description="Success",
     *         @OA\JsonContent(type="array", @OA\Items())
     *     ),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function getAllJobs(Request $request, Utils $utils)
    {

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $auth_id =  auth('sanctum')->user()->id;

        $jobs = EmployerJobs::with([
            "users" => function ($query) {
                $query->select('id', 'profile_image'); // Adjust fields as needed
            }
        ])->withCount(["jobMerging"])
            ->where("user_id", $auth_id)
            ->orderBy("id", "DESC")
            ->get();

        return $utils->message("Success", $jobs, 200);
    }
    /**
     * @OA\Post(
     *     path="/api/v1/employer/applicants",
     *     summary="Get all applicants for a specific job",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"job_id"},
     *                 @OA\Property(
     *                     property="job_id",
     *                     type="integer",
     *                     description="ID of the Job",
     *                     example=123
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="200",
     *         description="Success",
     *         @OA\JsonContent(type="array", @OA\Items())
     *     ),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function allApplicants(Request $request, Utils $utils)
    {

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $auth_id =  auth('sanctum')->user()->id;
        $service = JobMerging::leftJoin('users', 'users.id', '=', 'job_mergings.employer_id')
            ->where('job_mergings.employer_id', $auth_id)
            ->where("job_mergings.approved", ">", 0)
            ->where("job_mergings.approved", "!=", 2)
            ->orderBy("job_mergings.id", "DESC")
            ->get(["user_id", "employer_id", "job_mergings.id AS job_merging_id", "approved", "full_name", "availability", "phone", "work_experience"]);

        foreach ($service as $row){
            $user = User::where('id',$row->user_id)->get(["full_name", "availability", "phone", "work_experience", "identity"]);
            if(count($user) > 0){
                $row["full_name"] = $user[0]["full_name"];
                $row["availability"] = $user[0]["availability"];
                $row["phone"] =$user[0]["phone"];
                $row["work_experience"] = $user[0]["work_experience"];
                $row["applicant_identity"] = $user[0]["identity"];

            }
        }

        return $utils->message("Success", new AssignedCandidate($service), 200);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/employer/hire-me",
     *     summary="Request for this candidate",
     *     tags={"Employer"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"candidate_identity", "full_name", "employer_phone", "employer_identity", "employer_email"},
     *                 @OA\Property(
     *                     property="candidate_identity",
     *                     type="string",
     *                     description="Candidate Identity",
     *                     example="123"
     *                 ),
     *                 @OA\Property(
     *                     property="full_name",
     *                     type="string",
     *                     description="Full Name",
     *                     example="John Doe"
     *                 ),
     *                 @OA\Property(
     *                     property="employer_phone",
     *                     type="string",
     *                     description="Employer Phone number",
     *                     example="08012345678"
     *                 ),
     *                 @OA\Property(
     *                     property="employer_email",
     *                     type="string",
     *                     description="Employer email",
     *                     example="employer@example.com"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="200",
     *         description="Success",
     *         @OA\JsonContent(type="object")
     *     ),
     *     @OA\Response(response="404", description="Function not Found"),
     *     @OA\Response(response="500", description="Server Error"),
     *     @OA\Response(response="422", description="Validation Error")
     * )
     */

    public function hireMe(Request $request, Utils $utils)
    {

        $request->validate([
            "full_name" => "required",
            "employer_phone" => "required",
            "candidate_identity" => "required",
            "employer_email" => "required"
        ]);

        try {

            $identity =  $request->get("candidate_identity");
            $user = User::where("identity", $identity)->firstOrFail();
            // Your DB operations here
            DB::transaction(function () use ($request, $user) {
                $hire_me = new HireMe();
                $hire_me->candiate_id = $user->id;
                $hire_me->candidate_phone = $user->phone;
                $hire_me->client_name = $request->get("full_name");
                $hire_me->client_phone = $request->get("employer_phone");
                $hire_me->client_email = $request->get("employer_email");
                $hire_me->save();

                return true;
            });
            return $utils->message("success", "Our Client service officer will contact you as soon as possible.", 200);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::info("msg", ["info" => $e->getMessage()]);
            return  $e->getMessage();
        }


    }
    /**
     * @OA\Get(
     *     path="/api/v1/employer/dashboard",
     *     operationId="EmployerDashboard",
     *     tags={"Employer"},
     *     summary="Get employer dashboard data",
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="featured_candidate",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="full_name", type="string"),
     *                     @OA\Property(property="profile_image", type="string"),
     *                     @OA\Property(property="identity", type="string"),
     *                     @OA\Property(property="job_preference", type="string"),
     *                 )
     *             ),
     *             @OA\Property(
     *                 property="Job_history",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="job_title", type="string"),
     *                     @OA\Property(property="basic_salary", type="string"),
     *                     @OA\Property(property="work_type", type="string"),
     *                     @OA\Property(property="hire_type", type="string"),
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response=404, description="Function not Found"),
     *     @OA\Response(response=500, description="Server Error"),
     *     @OA\Response(response=422, description="Validation Error")
     * )
     */

    public function dashboard(Request $request, Utils $utils)
    {

        $user_id = $request->get("user_id");
//        $messages = ChatMessages::where('sender_id', Auth::user()->id)->orWhere('receiver_id', Auth::user()->id)->count();

        $jobs = EmployerJobs::where("user_id", $user_id)->orderBy("created_at", "DESC")->limit(5)->get(["job_title", "basic_salary", "work_type", "hire_type"]);
        $candidates = User::where("role", "Artisan")->limit(10)->orderBy("created_at", "DESC")->get(["profile_image", "full_name", "identity", "job_preference"]);
        $data = [
            "featured_candidate" => $candidates,
            "Job_history" => $jobs
        ];
        return $utils->message("Success", $data, 200);

    }
}
