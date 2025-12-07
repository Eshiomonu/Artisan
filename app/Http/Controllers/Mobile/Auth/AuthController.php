<?php

namespace App\Http\Controllers\Mobile\Auth;
use App\Enums\TokenAbility;
use App\Helpers\CommonHelpers;
use App\Http\Controllers\Mobile\Controller;
use App\Mail\VerificationEmail;
use App\Mail\WelcomeToArtisanOga;
use App\Models\AgentCandidates;
use App\Models\AgentLinks;
use App\Models\ArtisanAssignedSkills;
use App\Models\AwardsAndCertificates;
use App\Models\BusinessCategory;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Invoices;
use App\Models\Payments;
use App\Models\States;
use App\Models\User;
use App\Utils\Utils;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{

    /**
     * @OA\Post(
     *     path="/api/v1/resend-code",
     *     summary="Register a Candidate",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"email"},
     *                  @OA\Property(
     *                     property="email",
     *                     type="string",
     *                     description="Email address",
     *                     example="example@example.com"
     *                 ),
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Registration completed successfully"),
     *     @OA\Response(response="404", description="Function not found"),
     *     @OA\Response(response="500", description="Server error"),
     *     @OA\Response(response="422", description="Validation error")
     * )
     */
    public function resendCode(Request $request, Utils $utils)
    {
        $request->validate(["email"]);
        $verifyCode = CommonHelpers::code_ref(6);
        $email = $request->get("email");
        try {
            $post = new User();
            DB::transaction(function () use ($verifyCode, $email) {
                $user = User::where("email", $email)->firstOrFail();
                $user->verify_code = $verifyCode;
                $user->update();
            });
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
        }
        $mailData = [
            "code" => $verifyCode,
        ];
        Mail::to($email)->send(new VerificationEmail($mailData));
        return $utils->message("success", "Verification Sent Successfully.", 200);

    }

    public function verifyUserAccount(Request $request, Utils $utils): string
    {

        if (!$request->user())
            return $utils->message("Success", "Unauthorized Access", 400);

        $verify_code = $request->segment(6);

        $check = User::where('verify_code', $verify_code)->where('status',0)->get();
        if($check->count() > 0){
            $data = User::find($check[0]->id);

            if($check[0]->role === "Employer"){
                $data->status = 1;
            }
            $data->is_verified = 1;
            $data->update();

            return $utils->message("success", "Verification Successful. Go Back to the app and login", 200);


        }else {
            return $utils->message("error", "Incorrect Code", 400);

        }

    }

    /**
     * @OA\Post(
     *     path="/api/v1/candidate/signup",
     *     summary="Register a Candidate",
     *     tags={"Candidate"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"fullname", "email", "password", "password_confirmation", "phone", "passport"},
     *                 @OA\Property(
     *                     property="passport",
     *                     type="string",
     *                     format="binary",
     *                     description="Upload passport photo"
     *                 ),
     *                 @OA\Property(
     *                     property="resume",
     *                     type="string",
     *                     format="binary",
     *                     description="Upload a CV"
     *                 ),
     *                 @OA\Property(
     *                     property="fullname",
     *                     type="string",
     *                     description="Full name",
     *                     example="John Doe"
     *                 ),
     *                 @OA\Property(
     *                     property="email",
     *                     type="string",
     *                     description="Email address",
     *                     example="example@example.com"
     *                 ),
     *                 @OA\Property(
     *                     property="password",
     *                     type="string",
     *                     description="Password",
     *                     example="password123"
     *                 ),
     *                 @OA\Property(
     *                     property="password_confirmation",
     *                     type="string",
     *                     description="Password confirmation",
     *                     example="password123"
     *                 ),
     *                 @OA\Property(
     *                     property="phone",
     *                     type="string",
     *                     description="Phone number",
     *                     example="08012345678"
     *                 ),
     *                 @OA\Property(
     *                     property="DateOfBirth",
     *                     type="string",
     *                     description="Date Of Birth",
     *                     example="1990-01-01"
     *                 ),
     *                 @OA\Property(
     *                     property="StreetAddress",
     *                     type="string",
     *                     description="Street Address",
     *                     example="123 Main St"
     *                 ),
     *                 @OA\Property(
     *                     property="country",
     *                     type="string",
     *                     description="Country code",
     *                     example="161"
     *                 ),
     *                 @OA\Property(
     *                     property="states",
     *                     type="string",
     *                     description="State",
     *                     example="Lagos"
     *                 ),
     *                 @OA\Property(
     *                     property="city",
     *                     type="string",
     *                     description="City",
     *                     example="Ikeja"
     *                 ),
     *                 @OA\Property(
     *                     property="employment_history",
     *                     type="string",
     *                     description="No Employment History or Employment History",
     *                     example="No Employment History"
     *                 ),
     *                 @OA\Property(
     *                     property="company_name",
     *                     type="string",
     *                     description="Company Name",
     *                     example="Acme Corp"
     *                 ),
     *                 @OA\Property(
     *                     property="job_title",
     *                     type="string",
     *                     format="string",
     *                     description="Job Title",
     *                     example="Software Engineer"
     *                 ),
     *                 @OA\Property(
     *                     property="job_description",
     *                     type="string",
     *                     format="string",
     *                     description="What did you do for the company",
     *                     example="Software Engineer"
     *                 ),
     *                 @OA\Property(
     *                     property="end_year",
     *                     type="string",
     *                     description="End year",
     *                     example="2023"
     *                 ),
     *                 @OA\Property(
     *                     property="start_year",
     *                     type="string",
     *                     description="Start year",
     *                     example="2020"
     *                 ),
     *                 @OA\Property(
     *                     property="education_qualification",
     *                     type="string",
     *                     description="Education Qualification",
     *                     example="University"
     *                 ),
     *                 @OA\Property(
     *                     property="school_name",
     *                     type="string",
     *                     description="School Name",
     *                     example="University of Lagos"
     *                 ),
     *                 @OA\Property(
     *                     property="course_name",
     *                     type="string",
     *                     description="Course Name",
     *                     example="Computer Science"
     *                 ),
     *                 @OA\Property(
     *                     property="award_title",
     *                     type="string",
     *                     description="Award Title",
     *                     example="Best Student"
     *                 ),
     *                 @OA\Property(
     *                     property="award_year",
     *                     type="string",
     *                     description="Award Year",
     *                     example="2019"
     *                 ),
     *                 @OA\Property(
     *                     property="categories",
     *                     type="string",
     *                     description="Categories",
     *                     example="2"
     *                 ),
     *                 @OA\Property(
     *                       property="artisan_skills",
     *                       type="array",
     *                       items={
     *                           @OA\Items(type="string", enum={"Corset", "Bridal", "Python", "Java", "C#", "Ruby"}),
     *                       },
     *                       description="List of selected skills (can select multiple)",
     *                       uniqueItems=true
     *                   ),
     *                 @OA\Property(
     *                     property="guarantor_name",
     *                     type="string",
     *                     description="Guarantor Name",
     *                     example="Jane Doe"
     *                 ),
     *                 @OA\Property(
     *                     property="guarantor_address",
     *                     type="string",
     *                     description="Guarantor Address",
     *                     example="456 Elm St"
     *                 ),
     *                 @OA\Property(
     *                     property="guarantor_phone",
     *                     type="string",
     *                     description="Guarantor Phone",
     *                     example="08098765432"
     *                 ),
     *                 @OA\Property(
     *                     property="guarantor_email",
     *                     type="string",
     *                     description="Guarantor Email",
     *                     example="guarantor@example.com"
     *                 ),
     *                 @OA\Property(
     *                     property="gender",
     *                     type="string",
     *                     description="Gender",
     *                     example="Male"
     *                 ),
     *                 @OA\Property(
     *                     property="job_type",
     *                     type="string",
     *                     description="Job Type",
     *                     example="Full Time"
     *                 ),
     *                 @OA\Property(
     *                     property="whatsapp_number",
     *                     type="string",
     *                     description="WhatsApp Number",
     *                     example="+2347012345678"
     *                 ),
     *                 @OA\Property(
     *                     property="service_description",
     *                     type="string",
     *                     description="Describe what you can do",
     *                     example="I can sow corset"
     *                 ),
     *                 @OA\Property(
     *                     property="years_of_experience",
     *                     type="string",
     *                     description="Years Of Experience",
     *                     example="5"
     *                 ),
     *                  @OA\Property(
     *                      property="year_of_graduation",
     *                      type="string",
     *                      description="year of graduation",
     *                      example="Ikeja"
     *                  ),
     *                   @OA\Property(
     *                       property="referral",
     *                       type="string",
     *                       description="Referral Code",
     *                       example="938393"
     *                   )
     *             )
     *         ),
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"fullname", "email", "password", "password_confirmation", "phone"},
     *                 @OA\Property(
     *                     property="fullname",
     *                     type="string",
     *                     description="Full name",
     *                     example="John Doe"
     *                 ),
     *                 @OA\Property(
     *                     property="email",
     *                     type="string",
     *                     description="Email address",
     *                     example="example@example.com"
     *                 ),
     *                 @OA\Property(
     *                     property="password",
     *                     type="string",
     *                     description="Password",
     *                     example="password123"
     *                 ),
     *                 @OA\Property(
     *                     property="password_confirmation",
     *                     type="string",
     *                     description="Password confirmation",
     *                     example="password123"
     *                 ),
     *                 @OA\Property(
     *                     property="phone",
     *                     type="string",
     *                     description="Phone number",
     *                     example="+2348012345678"
     *                 ),
     *                 @OA\Property(
     *                     property="StreetAddress",
     *                     type="string",
     *                     description="Street Address",
     *                     example="123 Main St"
     *                 ),
     *                 @OA\Property(
     *                     property="country",
     *                     type="string",
     *                     description="Country code",
     *                     example="161"
     *                 ),
     *                 @OA\Property(
     *                     property="states",
     *                     type="string",
     *                     description="State",
     *                     example="Lagos"
     *                 ),
     *                 @OA\Property(
     *                     property="city",
     *                     type="string",
     *                     description="City",
     *                     example="Ikeja"
     *                 ),
     *                  @OA\Property(
     *                      property="year_of_graduation",
     *                      type="string",
     *                      description="year of graduation",
     *                      example="2018"
     *                  ),
     *                  @OA\Property(
     *                      property="degree",
     *                      type="string",
     *                      description="Degree",
     *                      example="B.sc"
     *                  ),
     *                  @OA\Property(
     *                      property="referral",
     *                      type="string",
     *                      description="Referral Code",
     *                      example="938393"
     *                  )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Registration completed successfully"),
     *     @OA\Response(response="404", description="Function not found"),
     *     @OA\Response(response="500", description="Server error"),
     *     @OA\Response(response="422", description="Validation error")
     * )
     */

    public function registerCandidate(Request $request, Utils $utils)
    {

        $validator =  Validator::make($request->all(), [
            'fullname' => 'required|string',
            'email' => 'string|email|max:255|unique:users',
            'phone' => 'required|numeric|unique:users',
            'password' => 'required|string|confirmed',
            'password_confirmation' => 'required',
            'gender' => 'required|string',
            'DateOfBirth' => 'required',
            'StreetAddress' => 'required',
            'country' => 'required|int',
            'states' => 'required',
            'city' => 'required',
            'employment_history' => 'required',
            'company_name' =>  "required_if:employment_history,==,Employment History",
            'job_title' =>  "required_if:employment_history,==,Employment History",
            'job_description' =>  "required_if:employment_history,==,Employment History",
            'start_year' =>  "required_if:employment_history,==,Employment History",
            'end_year' =>  "required_if:employment_history,==,Employment History",
            'categories' => 'required|int',
            'education_qualification' => 'required',
            'passport' => 'required|file|mimes:jpg,png|max:6144'
        ]);


        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);  // Return 422 Unprocessable Entity with validation errors
        }

        $passport = '';
        $resume="";
        $passport =  $request->file('passport');
        $resume =  $request->file('resume');
        if ($request->hasFile('passport') &&  $passport->isValid()) {
            $ext = $passport->extension();
            $imageName = 'image_' . time() . '.' . $ext;
            $passport =  $utils->uploadFile($imageName, $passport, "passports");
        }

        if ($request->hasFile('resume')  && $resume->isValid()){
            $ext = $resume->extension();
            $imageName = 'resume_' . time() . '.' . $ext;
            $resume =  $utils->uploadFile($imageName, $resume, "resumes");
        }


        $vCode =  random_int(100000, 999999);
        $email = $request->get("email");
        $about = $request->get("about");

        $identity   = CommonHelpers::generateCramp("user");
        $verify    = CommonHelpers::code_ref(6);

        $category  =  BusinessCategory::all();
        $identity   = CommonHelpers::generateCramp("user");
        $verify     = CommonHelpers::code_ref(6);
        $state    = States::where('id',$request->get("state"))->value('name');
        $code = $request->get("referral");


        try {

            DB::transaction(function () use($request, $code, $passport, $resume, $email, $utils, $identity, $vCode, $verify, $about) {
                $post                   = new User();
                $post->role             = "Artisan";
                $post->full_name        = $request->get("fullname");;
                $post->email            = $email;
                $post->about            = $about;
                $post->gender            = $request->get("gender");
                $post->password         = bcrypt($request->get("password"));
                $post->phone            = $request->get("phone");
                $post->date_of_birth    = $request->get("DateOfBirth") ?? null;
                $post->street_address   = $request->get("StreetAddress") ;
                $post->country         = $request->get("country") ?? null;
                $post->state         = $request->get("states") ?? null;
                $post->city         = $request->get("city") ?? null;
                $post->gender         = $request->get("gender") ?? null;
                $post->business_category = $request->get("categories");
                $post->work_experience  = $request->get("years_of_experience");
                $post->identity         = $identity;
                $post->package         = "no-package";
                $post->featured         = 0;
                $post->verify_code      = $verify;
                $post->job_type      = $request->get("job_type");;
                $post->service_description = $request->get("service_description");
                $post->profile_image = $passport["filePath"] ?? null;
                $post->resume = $resume["filePath"] ?? null;
                $post->education_qualification = $request->education_qualification;
                $post->employment_history = $request->employment_history;
                $post->company_name = $request->company_name;
                $post->guarantor_name = $request->guarantor_name;
                $post->guarantor_email = $request->guarantor_email;
                $post->guarantor_phone = $request->guarantor_phone;
                $post->guarantor_address = $request->guarantor_address;
                $post->verify_code   = $vCode;
                $post->password_reset = 1;
                $post->status = 0;
                $post->save();
                $insert_id = $post->id;



                if (!empty($code)){
                    if (AgentLinks::where("agent_code", $code)->exists()){
                        $agent = AgentLinks::where("agent_code", $code)->first();
                        $agentCandidate =  new AgentCandidates();
                        $agentCandidate->agent_id = $agent->agent_id;
                        $agentCandidate->candidate_id =$insert_id;
                        $agentCandidate->save();
                    }

                }
                if($request->education_qualification != "No Education"){
                    $post_education = new Education;
                    $post_education->user_id =  $insert_id;
                    $post_education->title = $request->school_name;
                    $post_education->purpose = $request->course_name ?? null;
                    $post_education->degree = $request->degree;
                    $post_education->year = $request->year_of_graduation;
                    $post_education->save();
                }


                if($request->employment_history == "Employment History"){
                    $post_employment = new Experience;
                    $post_employment->user_id =  $insert_id;
                    $post_employment->title = $request->company_name;
                    $post_employment->purpose = $request->job_title;
                    $post_employment->desc = $request->job_description;
                    $post_employment->start_year = $request->start_year;
                    $post_employment->end_year = $request->end_year;
                    $post_employment->save();
                }

                $skills = explode(",", $request->get("artisan_skills"));
                if (count($skills) > 0){
                    foreach ($skills as $skill){
                        $artisan_skill = new ArtisanAssignedSkills();
                        $artisan_skill->user_id = $insert_id;
                        $artisan_skill->skills = $skill;
                        $artisan_skill->save();
                    }

                }
            });
            $mailData = [
                "code" => $vCode,
            ];
            Mail::to($email)->send(new VerificationEmail($mailData));

            return $utils->message("success", "Registration successful. Check you email to verify your account", 200);


        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return $utils->message("error", "Network Error. Try Again", 400);
        }
    }



    /**
     * @OA\Post(
     *     path="/api/v1/verify-employer",
     *     summary="Verify Employer",
     *     @OA\Parameter(
     *         name="email",
     *         in="query",
     *         description="Email of the user",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="code",
     *         in="query",
     *         description="code",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response="201", description="Your account has been verified"),
     *
     * )
     *
     *     */
    public function verifyEmployer(Request $request, Utils $utils)
    {

        $request->validate([
            "email" => "required|email",
            "code" => "required|integer"
        ]);
        $verify_code = $request->get("code");

        $check = User::where('verify_code', $verify_code)->where('status', 0)->where("email", $request->get("email"))->get(["id", "verify_code", "email", "full_name"]);
        if($check->count() > 0){
            $data = User::find($check[0]->id);

            if($check[0]->role === "Employer"){
                $data->status = 1;
            }
            $data->is_verified = 1;
            $data->update();

            return $utils->message("Success", $check, 200);

        }else {
            return $utils->message("Success", "Invalid Code", 200);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/v1/verify-payment-1",
     *     summary="Verify Payment",
     *     @OA\Parameter(
     *         name="payment_id",
     *         in="query",
     *         description="Payment ID",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response="201", description="Payment Verification"),
     *
     * )
     *
     *     */
    public function verifyPayment1(Request $request, Utils $utils)
    {

        $request->validate([
            "payment_id" => "required"
        ]);
        $identity = $request->get("payment_id");

        $check = Invoices::where('identity', $identity)->update(["status" => 2]);
        return $utils->message("Success", $check, 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/verify-payment-2",
     *     summary="Verify Payment",
     *     @OA\Parameter(
     *         name="payment_id",
     *         in="query",
     *         description="Payment ID",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response="201", description="Payment Verification"),
     *
     * )
     *
     *     */
    public function verifyPayment2(Request $request, Utils $utils)
    {

        $request->validate([
            "payment_id" => "required"
        ]);
        $identity = $request->get("payment_id");

        $check = Invoices::where('identity', $identity)->update(["status" => 4]);
        return $utils->message("Success", $check, 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/employer/signup",
     *     summary="Register an Employer",
     *     tags={"Employer"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *            mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"fullname", "email", "password", "confirm_password", "phone", "country", "state", "city", "company_name"},     *
     *                   @OA\Property(
     *                       property="logo",
     *                       type="string",
     *                       format="binary",
     *                       description="Upload passport photo"
     *                   ),
     *                 @OA\Property(
     *                     property="fullname",
     *                     description="User's name",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="email",
     *                     description="User's email",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="password",
     *                     description="User's password",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="confirm_password",
     *                     description="Password confirmation",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="phone",
     *                     description="User's phone",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="country",
     *                     description="User's country id",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="state",
     *                     description="User's state name",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="city",
     *                     description="User's city name",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="company_name",
     *                     description="User's company name",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="gender",
     *                     description="User's gender",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     description="User's title",
     *                     type="string"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="User registered successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function registerEmployer(Request $request, Utils $utils)
    {
        $request->validate([
            "fullname" => "required",
            "email" => "required|email|unique:users",
            "password" => "required|same:confirm_password",
            "confirm_password" => "required",
            "gender" => "required",
            "phone" => "required|unique:users|numeric",
            "country" => "required|numeric",
            "state" => "required",
            "city" => "required",
            "company_name" => "required",
            "logo" => "sometimes|required|max:5120",
        ]);


        $gender = $request->get("gender");

        $identity = CommonHelpers::generateCramp("user");
        $verifycode = CommonHelpers::code_ref(6);
        $email = $request->email;
        if(User::where("email", $request->get("email"))->where("phone", $request->get("phone"))->exists()){
            return $utils->message("Success", "User Already Exist", 500);
        }

        $logos = '';
        $file = $request->file("logo");

        if ($request->hasFile('logo')  && $file->isValid()){
            $ext = $file->extension();
            $imageName = 'logos/image_' . time() . '.' . $ext;
            $passport =  $utils->uploadFile($imageName, $file, "logos");

        }
        try {
            $post = new User();
            DB::transaction(function () use ($request, $email,  $gender, $identity, $verifycode, $post) {
                $post->role = "Employer";
                $post->full_name = $request->fullname;
                $post->email = $email;
                $post->gender = $gender;
                $post->password = bcrypt($request->password);
                $post->phone = $request->phone;
                $post->country = $request->country;
                $post->state = $request->states;
                $post->city =  $request->city;
                $post->company_name =  $request->company_name;
                $post->is_admin = 2;
                $post->identity  = $identity;
                $post->status = 0;
                $post->verify_code   = $verifycode;
                $post->profile_image   = $logo ?? null;
                $post->save();

                return true;
            });


            if($post->id) {
                $mailData = [
                    "code" => $verifycode,
                ];
                Mail::to($email)->send(new VerificationEmail($mailData));

                return $utils->message("Success", "Registration Successful. Email was sent to you for verification. Kindly check your email", 200);
            }else {
                return $utils->message("error", "Error Occurred", 400);
            }
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
        }
    }

    /**
     * @OA\Post(
     *     path="/api/v1/refresh-token",
     *     summary="Get a new Token",
     *      tags={"Authentication"},
     *      security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="rtoken",
     *         in="query",
     *         description="refresh token",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),

     *     @OA\Response(response="201", description="Get a new Token"),
     *     @OA\Response(response="422", description="Validation errors")
     * )
     */
    public function refreshToken(Request $request, Utils $utils)
    {
        $request->validate([
            "rtoken" => "required"
        ]);
        $accessToken = $request->user()->createToken('access_token', [TokenAbility::ACCESS_API->value], Carbon::now()->addMinutes(config('sanctum.ac_expiration')))->plainTextToken;
        return $utils->message("Success", ["token" =>  $accessToken], 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/login",
     *     summary="Login a new user",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"options", "password"},
     *                 @OA\Property(
     *                     property="options",
     *                     description="User's email, name, or phone",
     *                     type="string",
     *                     example="samj@gmail.com"
     *                 ),
     *                 @OA\Property(
     *                     property="password",
     *                     description="User's password",
     *                     type="string",
     *                     example="12345"
     *                 ),
     *                 @OA\Property(
     *                     property="device_token",
     *                     description="Device Token",
     *                     example="c57UdL5qS3ikg0NH4EnTWQ:APA91bFVckp48TnZAHhhPaQhNJXkt9SkrKde1XNdw7lwYuzh7mm6uF09DjTpcoM3rj0SYb37a-tiVGZBcCdKWNiZxdcFuM7jUxMbT9AzEaC6ODxUPsGmhFE",
     *                     type="string",
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="201",
     *         description="User login successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="422",
     *         description="Validation errors",
     *         @OA\JsonContent()
     *     )
     * )
     */

    public function logins(Request $request, Utils $utils){

        $request->validate([
            "options" => "required",
            "password" => "required"
        ]);

        $options = $request->options;
        $check_instance = CommonHelpers::valid_email($options);
        $check_instance_phone = CommonHelpers::validate_phone_number($options);

        if($check_instance){
            $case = 0;
        }elseif($check_instance_phone) {
            $case = 1;
        }else{

            return $utils->message("Error", "Invalid Data", 400);
        }

        switch($case) {
            case 0:
                if(auth::attempt([
                    'email'=>$request->input('options'),
                    'password'=>$request->input('password')
                ])){
                    if( Auth::user()){
                        if(Auth::user()->status  == 0  && Auth::user()->is_admin  == 2) {
                            Auth::logout();
                            return $utils->message("Error", "Please verify your account.", 400);
                        }
                        if(Auth::user()->is_admin || (Auth::user()->is_admin == 0 && Auth::user()->role == "Artisan")) {

                            $authUser = Auth::user();
                            $success['token'] =  $authUser->createToken('access_token', [TokenAbility::ACCESS_API->value], Carbon::now()->addMinutes(config('sanctum.ac_expiration')))->plainTextToken;
                            $success['rtoken'] =  $authUser->createToken('refresh_token', [TokenAbility::ISSUE_ACCESS_TOKEN->value], Carbon::now()->addMinutes(config('sanctum.rt_expiration')))->plainTextToken;
                            $success['full_name'] =  $authUser->full_name;
                            $success['phone'] =  $authUser->phone;
                            $success['role'] =  $authUser->role;
                            $success['id'] =  $authUser->id;
                            $success['is_admin'] =  $authUser->is_admin;
                            $success['status'] =  $authUser->status;
                            $success['identity'] =  $authUser->identity;

                            User::where("id", Auth::id())->update(["device_token" => $request->get("device_token")]);
                            return $utils->message("Success", $success, 200);

                        }else {
                            return $utils->message("Error", "you are not allowed here!.", 400);


                        }

                    }
                    return $utils->message("Error", "Email Or Password didn't match.", 400);

                }
                return $utils->message("Error", "Email Or Password didn't match.", 400);

                break;
            case 1:
                if (auth::attempt([
                    'phone' => $request->input('options'),
                    'password' => $request->input('password'),
                ])) {
                    if( Auth::user()){
//                        if(Auth::user()->status  == 0 ) {
//                            Auth::logout();
//                            return back()->withInput()->with('error', "Your account is currently under review and will be approved by admin within 24 hours.");
//                        }
                        if(Auth::user()->is_admin  == 1) {

                            $authUser = Auth::user();
                            $success['token'] =  $authUser->createToken('access_token', [TokenAbility::ACCESS_API->value], Carbon::now()->addMinutes(config('sanctum.ac_expiration')))->plainTextToken;
                            $success['rtoken'] =  $authUser->createToken('refresh_token', [TokenAbility::ISSUE_ACCESS_TOKEN->value], Carbon::now()->addMinutes(config('sanctum.rt_expiration')))->plainTextToken;
                            $success['full_name'] =  $authUser->full_name;
                            $success['phone'] =  $authUser->phone;
                            $success['role'] =  $authUser->role;
                            $success['identity'] =  $authUser->identity;

                            return $utils->message("Success", $success, 200);
                        }elseif(Auth::user()->is_admin  == 0) {

                            $authUser = Auth::user();
                            $success['token'] =  $authUser->createToken('access_token', [TokenAbility::ACCESS_API->value], Carbon::now()->addMinutes(config('sanctum.ac_expiration')))->plainTextToken;
                            $success['rtoken'] =  $authUser->createToken('refresh_token', [TokenAbility::ISSUE_ACCESS_TOKEN->value], Carbon::now()->addMinutes(config('sanctum.rt_expiration')))->plainTextToken;
                            $success['full_name'] =  $authUser->full_name;
                            $success['phone'] =  $authUser->phone;
                            $success['role'] =  $authUser->role;
                            $success['identity'] =  $authUser->identity;
                            User::where("id", Auth::id())->update(["device_token" => $request->get("device_token")]);

                            return $utils->message("Success", $success, 200);
                        }elseif(Auth::user()->is_admin  == 2) {

                            $authUser = Auth::user();
                            $success['token'] =  $authUser->createToken('access_token', [TokenAbility::ACCESS_API->value], Carbon::now()->addMinutes(config('sanctum.ac_expiration')))->plainTextToken;
                            $success['rtoken'] =  $authUser->createToken('refresh_token', [TokenAbility::ISSUE_ACCESS_TOKEN->value], Carbon::now()->addMinutes(config('sanctum.rt_expiration')))->plainTextToken;
                            $success['full_name'] =  $authUser->full_name;
                            $success['phone'] =  $authUser->phone;
                            $success['role'] =  $authUser->role;
                            $success['identity'] =  $authUser->identity;

                            return $utils->message("Success", $success, 200);
                        }
                        else {
                            return $utils->message("Error", "you are not allowed here.", 400);

                        }

                    }
                }
                return $utils->message("Error", "Phone or password is wrong.", 400);

                break;
            default:
                return $utils->message("Error", "Nothing here.", 400);

        }
    }

}
