<?php

namespace App\Http\Controllers\Mobile;


use App\Mail\EmployerWelcomeMail;
use App\Models\User;
use App\Utils\Utils;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\VerificationEmail;
use App\Models\Mobile\Category;
use App\Models\Mobile\Invoices;
use App\Models\Mobile\Countries;
use App\Models\Mobile\Education;
use App\Mail\WelcomeToArtisanOga;
use App\Models\Mobile\Categories;
use App\Models\Mobile\Experience;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Models\Mobile\ArtisanSkill;
use App\Models\Mobile\EmployerJobs;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\Mobile\ArtisanGallery;
use App\Models\Mobile\CustomerRating;
use App\Mail\Mobile\PasswordCodeEmail;
use App\Models\Mobile\ArtisanServices;
use App\Models\Mobile\SkillAssessment;
use App\Mail\Mobile\ForgetPasswordMail;
use Illuminate\Support\Facades\Session;
use App\Http\Resources\EmployerResource;
use App\Mail\Mobile\ForgetPasswordsMail;
use App\Models\Mobile\JobAssignedSkills;
use Illuminate\Support\Facades\Validator;
use App\Models\Mobile\ClientBankTransfers;
use App\Http\Controllers\Mobile\Controller;
use App\Models\Mobile\ArtisanAssignedSkills;
use App\Models\Mobile\AwardsAndCertificates;
use App\Models\Mobile\SkillAssessmentAverage;
class CommonControllers extends Controller
{

    /**
     * @OA\Get(
     *     path="/api/v1/check-phone",
     *     summary="Get data with one input value",
     *     @OA\Parameter(
     *         name="phone",
     *         in="query",
     *         required=true,
     *         description="Phone Number",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Success")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad Request"
     *     )
     * )
     */
    public function checkPhone(Request $request, Utils $utils)
    {
        $request->validate([
            "phone" => "required",
        ]);

        if(User::where('phone', $request->get("phone"))->exists())
            $exist = true;
        else
            $exist = false;
        return $utils->message("success",  $exist, 200);

    }

    /**
     * @OA\Get(
     *     path="/api/v1/check-email",
     *     summary="Get data with one input value",
     *     @OA\Parameter(
     *         name="email",
     *         in="query",
     *         required=true,
     *         description="Enter email",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Success")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad Request"
     *     )
     * )
     */
    public function checkEmail(Request $request, Utils $utils)
    {
        $request->validate([
            "email" => "required|email",
        ]);

        if(User::where('email', $request->get("email"))->exists())
            $exist = true;
        else
            $exist = false;
        return $utils->message("success",  $exist, 200);

    }
    public function oneSignal()
    {
        return view("one-signal");
    }
    public function getEmployers(Utils $utils): JsonResponse
    {
        return $utils->message("success", User::where('role', 'Employer')->latest()->limit(5)->get() , 200);

    }
    public function getCandidates(Utils $utils): JsonResponse
    {
        return $utils->message("success", User::where('role', 'Artisan')->latest()->limit(5)->get() , 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/confirm-payment-1",
     *     summary="Payment by card",
     *     @OA\RequestBody(
     *         required=true,
     *         description="Payment details",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="identity",
     *                 type="string",
     *                 description="Invoice ID",
     *                 example="30621729089749571729089749110550"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="201",
     *         description="Payment Confirmed",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Payment not Found",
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
    public function confirmPayment1(Request $request, Utils $utils): string
    {


        $validator = Validator::make($request->all(), [
            'identity' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed!',
                'errors' => $validator->errors(),
            ], 422);
        }


       $paymentConfirmed = Invoices::where("identity", $request->get("identity"))->update(["status" => 2]);

        if ($paymentConfirmed)
            return $utils->message("success", "Payment Confirmed" , 200);

        return $utils->message("error", "Internal Server Error" , 500);


    }

    /**
     * @OA\Get (
     *     path="/api/v1/generate-cred",
     *     summary="Payment by card",
     *     @OA\Response(
     *         response="201",
     *         description="Payment Confirmed",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Payment not Found",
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
    public function generateCred(Request $request, Utils $utils): string
    {

        dd(config('database.connections.mysql'));

    }
    /**
     * @OA\Get (
     *     path="/api/v1/get-emails",
     *     summary="Payment by card",
     *     @OA\Response(
     *         response="201",
     *         description="Payment Confirmed",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Payment not Found",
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
    public function getEmails(Request $request, Utils $utils): string
    {

        return $utils->message("success", User::limit(30)->orderBy("id", "DESC")->get(["email"]), 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/confirm-payment-2",
     *     summary="Payment by card",
     *     @OA\RequestBody(
     *         required=true,
     *         description="Payment details",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="identity",
     *                 type="string",
     *                 description="Invoice ID",
     *                 example="30621729089749571729089749110550"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="201",
     *         description="Payment Confirmed",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Payment not Found",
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
    public function confirmPayment2(Request $request, Utils $utils): string
    {

        $validator = Validator::make($request->all(), [
            'identity' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed!',
                'errors' => $validator->errors(),
            ], 422);
        }

       $paymentConfirmed = Invoices::where("identity", $request->get("identity"))->update(["status" => 4]);

        if ($paymentConfirmed)
            return $utils->message("success", "Payment Confirmed" , 200);

        return $utils->message("error", "Internal Server Error" , 500);


    }
    /**
     * @OA\Get (
     *     path="/api/v1/get-all-jobs",
     *     summary="Get All Jobs",
     *     @OA\Response(response="201", description="Categories with Jobs", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *
     * )
     * **/
    public function getAllJobs(Utils $utils): JsonResponse
    {

        $allJobs = EmployerJobs::with([
            "users" => function ($query) {
                $query->select('id', 'profile_image','status'); // Adjust fields as needed
            },
            "jobAssignedSkills"

        ])->orderBy("id", "DESC")->get();
        return $utils->message("success", $allJobs , 200);

    }
    /**
     * @OA\Get (
     *     path="/api/v1/countries/states",
     *     summary="Get  States",
     *      @OA\Parameter(
     *          name="country_id",
     *          in="query",
     *          description="country_id",
     *          required=true,
     *          @OA\Schema(type="string")
     *      ),
     *     @OA\Response(response="201", description="Country States", @OA\JsonContent()),
     *     @OA\Response(response="404", description="States not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *
     * )
     * **/
    public function getStatesByCountry(Request $request, Utils $utils)
    {
        $request->validate([
            'country_id' => 'required',
        ]);
       try{
           $states =   \App\Models\States::where('country_id',$request->get("country_id"))->orderBy("name", "ASC")->get();
           return $utils->message("success", $states , 200);

        }catch (\Exception $e){} {
           Log::error($e->getMessage());
        }
    }

    /**
     * @OA\Patch (
     *     path="/api/v1/update-password",
     *     summary="Update Password",
     *      security={{"sanctum": {}}},
     *      @OA\Parameter(
     *          name="current_password",
     *          in="query",
     *          description="current_password",
     *          required=true,
     *          @OA\Schema(type="string")
     *      ),
     *      @OA\Parameter(
     *          name="new_password",
     *          in="query",
     *          description="new_password",
     *          required=true,
     *          @OA\Schema(type="string")
     *      ),
     *      @OA\Parameter(
     *          name="confirm_password",
     *          in="query",
     *          description="confirm_password",
     *          required=true,
     *          @OA\Schema(type="string")
     *      ),
     *     @OA\Response(response="201", description="Reset Password", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Page not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *
     * )
     * **/
    public function updatePassword(Request $request, Utils $utils)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|max:20|same:confirm_password',
            'confirm_password' => 'required|min:8|max:20'
        ]);


        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 401);

       try{
           $user_id =  auth('sanctum')->user()->id;
           $current_password = $request->get("current_password");
           $new_password = $request->get("new_password");
           $user = User::find($user_id);
           if(!Hash::check($current_password, $user->password))
               return $utils->message("error", "Password Does not match" , 400);
           $user->password = Hash::make($new_password);
           $user->update();

            if ($user)
                return $utils->message("success", "Password Updated Successfully." , 200);

        }catch (\Exception $e){} {
           Log::error($e->getMessage());
        }
    }


    /**
     * @OA\Get (
     *     path="/api/v1/categories-with-jobs",
     *     summary="Get All Country",
     *     @OA\Response(response="201", description="Categories with Jobs", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *
     * )
     * **/
    public function getCategoriesWithJobs(Utils $utils): JsonResponse
    {
        $categoryWithJobs = Categories::withCount("employerJobs")->limit(7)->get();
        return $utils->message("success", $categoryWithJobs , 200);

    }
    /**
     * @OA\Get (
     *     path="/api/v1/countries",
     *     summary="Get All Country",
     *     @OA\Response(response="201", description="Your account has been verified", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *
     * )
     * **/
    public function getCountries(Utils $utils): JsonResponse
    {
        return $utils->message("success", Countries::all(["id", "name"]), 200);

    }
    /**
     * @OA\Get (
     *     path="/api/v1/featured-candidates",
     *     summary="Get Featured Candidates",
     *     @OA\Response(response="201", description="Get Featured Candidates", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *
     * )
     * **/
    public function featuredCandidates(Utils $utils): JsonResponse
    {

        $featuredCandidates = DB::table('users')->join("categories", "categories.id", "=", "users.business_category")->where('featured', 1)->where('status',1)->where('role','Artisan')
            ->select('*')->take(6)->orderBy('id','DESC')
            ->select([
                'users.id',
                'categories.name as role',
                'users.full_name',
                'users.availability',
                'users.work_experience',
                'users.profile_image',
                'users.city',
                'users.identity',
                'users.status'
            ])
            ->get();
//        $featuredCandidates = CandidateResource::collection($featuredCandidates);
        return $utils->message("success", $featuredCandidates, 200);

    }
    /**
     * @OA\Get (
     *     path="/api/v1/featured-jobs",
     *     summary="Get featured Job",
     *     @OA\Response(response="201", description="Get all Featured Jobs", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *
     * )
     * **/
    public function featuredJobs(Utils $utils): JsonResponse
    {

        $featuredJobs = DB::table('employer_jobs')->where('featured', 1)->where('status',1)
            ->select('*')->take(6)->orderBy('id','DESC')
            ->get();

        return $utils->message("success", $featuredJobs, 200);

    }


    /**
     * @OA\Post(
     *     path="/api/v1/forget-password",
     *     summary="Verify Employer",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"email"},
     *                 @OA\Property(
     *                     property="email",
     *                     description="Email of the user",
     *                     type="string",
     *                     example="user@example.com"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Your account has been verified", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     * )
     */

    public function forgetPassword(Request $request, Utils $utils)
    {
        $request->validate([
            "email" => "required|string",
        ]);

        $email = $request->get("email");
        if(!User::where('email', $email)->exists())
            return $utils->message("error", "User Not Found", 404);
        $vCode =  random_int(100000, 999999);

        User::where("email", $email)->update(["password_reset" => $vCode]);

        $mailData = [
            "code" => $vCode,
        ];
        Mail::to($email)->send(new ForgetPasswordsMail($mailData));
//        Mail::to($email)->send(new VerificationEmail($mailData));

        return $utils->message("success", "Email has been sent. Check your inbox.", 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/reset-password",
     *     summary="Verify Employer",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"email"},
     *                 @OA\Property(
     *                     property="email",
     *                     description="Email of the user",
     *                     type="string",
     *                     example="user@example.com"
     *                 ),
     *                 @OA\Property(
     *                     property="password",
     *                     description="Email of the user",
     *                     type="string",
     *                     example="user@example.com"
     *                 ),
     *                 @OA\Property(
     *                     property="password_confirmation",
     *                     description="Email of the user",
     *                     type="string",
     *                     example="user@example.com"
     *                 ),
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Your account has been verified", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     * )
     */

    public function resetPassword(Request $request, Utils $utils)
    {
        $request->validate([
            "email" => "required|string",
            "password" => "required|string|min:8|confirmed"
        ]);

        $email = $request->get("email");
        if(!User::where('email', $email)->exists())
            return $utils->message("error", "User Not Found", 404);

        $updatedPassword =  User::where("email", $email)->update(["password" => Hash::make($request->get("password"))]);
        if ($updatedPassword)
            return $utils->message("success", "Password Update Successful", 200);

    }


    /**
     * @OA\Post(
     *     path="/api/v1/verify-code",
     *     summary="Verify Employer",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"email","code"},
     *                 @OA\Property(
     *                     property="email",
     *                     description="Email of the user",
     *                     type="string",
     *                     example="user@example.com"
     *                 ),
     *                 @OA\Property(
     *                     property="code",
     *                     description="Verification Code",
     *                     type="string",
     *                     example="123456"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Your account has been verified", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     * )
     */

    public function verifyCode(Request $request, Utils $utils)
    {
        $request->validate([
            "email" => "required|string",
            "code" => "required|string",
        ]);

        $email = $request->get("email");
        $code = $request->get("code");

        if(!User::where('email', $email)->where('verify_code', $code)->exists())
            return $utils->message("error", "Code Not Found", 404);

        $details    =   [
            'name'=> User::where("email", $email)->value("full_name") ,
            'email'=> $request->get("email"),
        ];

        User::where('email', $email)->where('verify_code', $code)->update(["status" => 1]);
        Mail::to($request->email)->send(new EmployerWelcomeMail($details));

        return $utils->message("success", "Verification Code Successful.", 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/verify-password-reset-code",
     *     summary="Verify Employer && Candidates",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"email", "code"},
     *                 @OA\Property(
     *                     property="email",
     *                     description="Email of the user",
     *                     type="string",
     *                     example="user@example.com"
     *                 ),
     *                 @OA\Property(
     *                     property="code",
     *                     description="Password Reset Code",
     *                     type="string",
     *                     example="123456"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Your account has been verified", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     * )
     */

    public function verifyPasswordResetCode(Request $request, Utils $utils)
    {
        $request->validate([
            "email" => "required|string",
            "code" => "required|string",
        ]);

        $email = $request->get("email");
        $code = $request->get("code");


        if(!User::where('email', $email)->where('password_reset', $code)->exists())
            return $utils->message("success", "Invalid Code", 200);


        return $utils->message("success", "Verification Successful", 200);

    }


    /**
     * @OA\Post(
     *     path="/api/v1/change-password",
     *     summary="Verify Employer && Candidates",
     *     tags={"Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"email", "code"},
     *                 @OA\Property(
     *                     property="email",
     *                     description="Email of the user",
     *                     type="string",
     *                     example="user@example.com"
     *                 ),
     *                 @OA\Property(
     *                     property="passord",
     *                     description="Password",
     *                     type="string",
     *                     example="123456"
     *                 ),
     *                 @OA\Property(
     *                     property="confirm_passord",
     *                     description="Confirm Password ",
     *                     type="string",
     *                     example="123456"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="201", description="Your account has been verified", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     * )
     */
    public function changePassword(Request $request, Utils $utils)
    {
        $request->validate([
            "email" => "required|string",
            "password" => "required|string",
            "confirm_password" => "required|string"
        ]);


        try{

            $user = User::where("email", $request->get("email"))->first();
            $user->password = Hash::make($request->get("password"));
            $user->update();

            if ($user)
                return $utils->message("success", "Password Updated Successfully." , 200);

        }catch (\Exception $e){} {
            Log::error($e->getMessage());
        return $utils->message("success", "Network Error. Try again", 400);
        }

    }
    /**
     * @OA\Post  (
     *     path="/api/v1/job-details",
     *     summary="Get Job Description",
     *     @OA\Parameter(
     *         name="identity",
     *         in="query",
     *         description="identity",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response="200", description="View Job Description", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *     )
     **/

    public function ViewJobDescription(Request $request, Utils $utils): JsonResponse
    {

        $request->validate([
            "identity" => 'required'
        ]);
        $identity = $request->get("identity");
        if (!EmployerJobs::where('identity', $identity)->exists())
            return $utils->message("error", "Job Not Found", 404);

        $result =  EmployerJobs::with("users")->where('identity', $identity)->first();
        $job_skills = JobAssignedSkills::where("job_id", $result->id)->get();
        $listed = ['result' => $result, "job_skills" => $job_skills];
        return $utils->message("Success", $listed, 200);

    }

    /**
     * @OA\Get  (
     *     path="/api/v1/employer/profile",
     *     summary="Get User Profile",
     *     tags={"Employer"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(response="200", description="Get User Profile"),
     *     @OA\Response(response="500", description="Server Error")
     * )
     * */
    public function getEmployerProfile(Request $request, Utils $utils)
    {

        if (!$request->user())
            return $utils->message("Success", "Unauthorized Access", 400);

        $user_id =  auth('sanctum')->user()->id;
        if (!User::where("id", $user_id)->exists())
            return  $utils->message("error", "User Not Found" , 404);


        $user = User::where("id", $user_id)->firstOrFail();
        return  $utils->message("success", New EmployerResource($user)  , 200);

    }

    /**
     * @OA\Get  (
     *     path="/api/v1/candidate/profile",
     *     summary="Get Candidate Profile",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(response="200", description="Get User Profile"),
     *     @OA\Response(response="500", description="Server Error")
     * )
     * */
    public function getCandidateProfile(Request $request, Utils $utils)
    {

        if (!$request->user())
            return $utils->message("Success", "Unauthorized Access", 400);

        $user_id =  auth('sanctum')->user()->id;
        if (!User::where("id", $user_id)->exists())
            return  $utils->message("error", "User Not Found" , 404);

         $profile = $utils->getCandidateProfile($user_id);

        return  $utils->message("success", $profile , 200);

    }


    /**
     * @OA\Post  (
     *     path="/api/v1/category/job",
     *     summary="Get Job Description",
     *     @OA\Parameter(
     *         name="job_slug",
     *         in="query",
     *         description="job_slug",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response="200", description="View Job Description", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *     )
     **/
    public function getCategoryJobs(Request $request , Utils $utils): JsonResponse
    {
        $request->validate([
            "job_slug" => 'required'
        ]);
        $business_category_id = Category::where('link',$request->job_slug)->value('id') ?? 0;
        $employers_job = EmployerJobs::where('business_category_id', $business_category_id)->where("job_status", "new")->orderBy("created_at", "DESC")->get();
        $listed = ['employers_job' => $employers_job];
        return $utils->message("Success", $employers_job, 200);

    }


    /**
     * @OA\Get (
     *     path="/api/v1/get-user-details",
     *     summary="Get Candidate Details",
     *     security={{"sanctum": {}}},
     *     @OA\Response(response="200", description="View Candidate Details", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *     )
     **/
    public function getCandidateDetails(Request $request, Utils $utils)
    {


        $skill_type = "TS";
        $user_id = User::where('id', $id)->get();
        $user = User::where('identity', $id)->with(["SkillAssessmentMerging" => function($q) use($skill_type) {
            $q->where('skill_type', '=', $skill_type); // '=' is optional
        }, "SkillAssessmentAverage" => function($q) use($user_id) {
            $q->where('user_id', '=', $user_id); // '=' is optional
        }])->orderBy("created_at", "DESC")->get();
        $skill_type = "SS";
        $users_with_ss = User::where('identity', $id)->with(["SkillAssessmentMerging" => function($q) use($skill_type) {
            $q->where('skill_type', '=', $skill_type); // '=' is optional
        }, "SkillAssessmentAverage" => function($q) use($user_id) {
            $q->where('user_id', '=', $user_id); // '=' is optional
        }])->orderBy("created_at", "DESC")->get();


        $awards =  AwardsAndCertificates::where('user_id', $id)->get();
        $services = ArtisanServices::where('user_id', $id)->get();
        $education = Education::where('user_id', $id)->get();
        $experience = Experience::where('user_id', $id)->get();
        $reviews = CustomerRating::where('user_id', $id)->get();
        $gallery = ArtisanGallery::where('user_id',$id)->get();
        $artisan_assigned_skills = ArtisanAssignedSkills::where("user_id", $id)->get();
        $status = Session::get('status');
        $technicalSkillAssessment = SkillAssessment::where("skill_type", 'TS')->get(["id", "identity", "title"]);
        $softSkillAssessment = SkillAssessment::where("skill_type", 'SS')->get(["id", "identity", "title"]);
        $skillAssessmentAverage = SkillAssessmentAverage::where("user_id", $id)->get(["average"]);

        $listed = [
            "artisan_assigned_skills" => $artisan_assigned_skills,
            "users_with_ss" => $users_with_ss,
            "skillAssessmentAverage" => $skillAssessmentAverage,
            "softSkillAssessment" => $softSkillAssessment,
            "technicalSkillAssessment" => $technicalSkillAssessment,
            'user' => $user, 'awards' =>$awards,
            'education' => $education,
            'experience' => $experience,
            'reviews' => $reviews,
            'gallery' =>$gallery,
            'status' =>$status,
            'services' =>$services
        ];

        return $utils->message("Success", $listed, 200);

    }


    /**
     * @OA\Get (
     *     path="/api/v1/categories",
     *     summary="Get all Categories",
     *     security={{"sanctum": {}}},
     *     @OA\Response(response="200", description="View Candidate Details", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *     )
     **/
    public function getCategories(Utils $utils) : JsonResponse
    {

        $categories = Categories::all(["id", "name"]);
        return $utils->message("Success", $categories, 200);
    }


    /**
     * @OA\Get  (
     *     path="/api/v1/categories/skills",
     *     summary="Get Artisan skills",
     *     @OA\Parameter(
     *         name="category_id",
     *         in="query",
     *         description="category_id",
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Response(response="200", description="Get Artisan skills", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *     )
     **/
    public function getSkills(Request $request, Utils $utils) : JsonResponse
    {

        $request->validate([
            'category_id' => "required"
        ]);
        $skills =  ArtisanSkill::where("category_id", $request->get("category_id"))->get();
        return $utils->message("Success", $skills, 200);
    }
}
