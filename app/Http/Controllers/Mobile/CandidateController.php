<?php

namespace App\Http\Controllers\Mobile;

use App\Helpers\CommonHelpers;
use App\Http\Controllers\Controller;
use App\Http\Resources\CandidateResource;
use App\Models\ArtisanGallery;
use App\Models\ArtisansAssignedSkills;
use App\Models\ArtisanServices;
use App\Models\ArtisanSkill;
use App\Models\CustomerRating;
use App\Models\EmployerJobs;
use App\Models\JobMerging;
use App\Models\Notifications;
use App\Models\Recruiters;
use App\Models\SkillAssessment;
use App\Models\SkillAssessmentAverage;
use App\Models\WorkPhotos;
use App\Utils\Utils;
use App\Mail\WelcomeToArtisanOga;
use App\Models\ArtisanAssignedSkills;
use App\Models\AwardsAndCertificates;
use App\Models\BusinessCategory;
use App\Models\Education;
use App\Models\Experience;
use App\Models\States;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Kreait\Firebase\Factory;
use Psy\Util\Json;
use Kreait\Firebase\Messaging;


class CandidateController extends Controller
{

    public function dashboard(Request $request, Utils $utils){
        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());
        $featured_jobs =  EmployerJobs::leftJoin("recruiters", "employer_jobs.recruiter_id", "=", "recruiters.id")
                            ->where("employer_jobs.user_id", $user_id)
                            ->inRandomOrder()
                            ->limit(4)
                            ->get();
        $jobs = EmployerJobs::where("user_id", $user_id)->limit(5)->get();
        $data = [
            "featured_jobs" => $featured_jobs,
            "jobs" => $jobs
        ];
        return $utils->message("Success", $data, 200);
    }


    /**
     * @OA\Post (
     *     path="/api/v1/candidate/update-profile",
     *     summary="Update the profile of the Candidate",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 required={
     *                     "job_preference", "about_me", "skills", "years_of_experience", "full_name", "street_address", "city",
     *                     "phone",  "country_id", "state",
     *                     "date_of_birth", "guarantor_name", "guarantor_phone",
     *                     "guarantor_email", "guarantor_address"
     *                 },
     *                 @OA\Property(
     *                     property="profile_image",
     *                     type="string",
     *                     format="binary",
     *                     description="File representing the identity of the user"
     *                 ),
     *                 @OA\Property(
     *                     property="resume",
     *                     type="string",
     *                     format="binary",
     *                     description="File representing the resume of the user"
     *                 ),
     *                 @OA\Property(
     *                     property="years_of_experience",
     *                     type="integer",
     *                     description="Years of Experience",
     *                     example=5
     *                 ),
     *                 @OA\Property(
     *                     property="identity",
     *                     type="string",
     *                     description="Identity of the candidate",
     *                     example="30621666369185891666369185302329"
     *                 ),
     *                 @OA\Property(
     *                     property="full_name",
     *                     type="string",
     *                     description="Full name",
     *                     example="John Doe"
     *                 ),
     *                 @OA\Property(
     *                     property="street_address",
     *                     type="string",
     *                     description="Street address",
     *                     example="123 Main St"
     *                 ),
     *                 @OA\Property(
     *                     property="city",
     *                     type="string",
     *                     description="City",
     *                     example="Lagos"
     *                 ),
     *                 @OA\Property(
     *                     property="phone",
     *                     type="string",
     *                     description="Phone number",
     *                     example="+234123456789"
     *                 ),
     *                 @OA\Property(
     *                     property="date_of_birth",
     *                     type="string",
     *                     format="date",
     *                     description="Date of Birth",
     *                     example="1985-06-15"
     *                 ),
     *                 @OA\Property(
     *                     property="compensation_type",
     *                     type="string",
     *                     enum={"Salary", "Pay Per Job"},
     *                     example="salary"
     *                 ),
     *                 @OA\Property(
     *                     property="job_preference",
     *                     type="string",
     *                     description="Job Preference",
     *                     example="Full Time",
     *                     enum={"Full Time", "Contract", "Part Time"}
     *                 ),
     *                 @OA\Property(
     *                     property="about_me",
     *                     type="string",
     *                     description="Personal description",
     *                     example="I am a tailor"
     *                 ),
     *                 @OA\Property(
     *                     property="country_id",
     *                     type="integer",
     *                     description="Country ID",
     *                     example=161
     *                 ),
     *                 @OA\Property(
     *                     property="state",
     *                     type="string",
     *                     description="State",
     *                     example="Lagos"
     *                 ),
     *                 @OA\Property(
     *                     property="guarantor_name",
     *                     type="string",
     *                     description="Guarantor's name",
     *                     example="Stanley Joy"
     *                 ),
     *                 @OA\Property(
     *                     property="guarantor_phone",
     *                     type="string",
     *                     description="Guarantor's phone number",
     *                     example="0803928393"
     *                 ),
     *                 @OA\Property(
     *                     property="min_amount",
     *                     type="string",
     *                     description="Minimum Amount",
     *                     example="10000"
     *                 ),
     *                 @OA\Property(
     *                     property="max_amount",
     *                     type="string",
     *                     description="Maximum Amount",
     *                     example="50000"
     *                 ),
     *                 @OA\Property(
     *                     property="guarantor_email",
     *                     type="string",
     *                     description="Guarantor's email address",
     *                     example="guardian@mail.com"
     *                 ),
     *                 @OA\Property(
     *                     property="category",
     *                     type="integer",
     *                     description="category",
     *                     example="1"
     *                 ),
     *                 @OA\Property(
     *                     property="skills",
     *                     type="array",
     *                     description="List of skills",
     *                     @OA\Items(
     *                         type="string",
     *                         example="corset"
     *                     ),
     *                     example={"corset", "bidder"}
     *                 ),
     *                 @OA\Property(
     *                     property="guarantor_address",
     *                     type="string",
     *                     description="Guarantor's address",
     *                     example="No. 20 Okoye Street, Ikemu"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="200",
     *         description="Profile updated successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Function not found",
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

    public function updateProfile(Request $request, Utils $utils)
    {

        $validator = Validator::make($request->all(), [
            "full_name" => "required",
            "identity" => "required",
            "category" => "required",
            "compensation_type" => "required",
            "street_address" => "required",
            "job_preference" => "required",
            "date_of_birth" => "required",
            "city" => "required",
            "state" => "required",
            "phone" => "required",
            "years_of_experience" => "required|integer",
            'profile_image' => 'sometimes|file|mimes:png,gif,jpeg,jpg|max:2048',
//            'resume' => 'sometimes|file|mimes:pdf|max:2048',
            "about_me" => "required|string"
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $id = $request->user()->id;
        $state = States::where('id', $request->get("state_id"))->value('name');


        $user = User::find($id);
        $utils->deleteFile($user->profile_image);
        $utils->deleteFile($user->resumes);

        $passport = '';
        if ($request->has("profile_image")  && $request->file("profile_image")->isValid()) {
            $ext = $request->file('profile_image')->extension();
            $imageName = 'passports/image_' . time() . '.' . $ext;
            $passport = $utils->uploadFile($imageName, $request->file("profile_image"), "/passports");
        }

//        if ($request->has("resume")  && $request->file("resume")->isValid()) {
//            $ext = $request->file('resume')->extension();
//            $imageName = 'resume/resume_' . time() . '.' . $ext;
//            $resume = $utils->uploadFile($imageName, $request->file("resume"), "/resume");
//        }


        $post = User::find($id);
        $post->full_name = $request->get("full_name");
        $post->phone = $request->get("phone");
        $post->service_description = $request->get("about_me");
        $post->compensation_type = $request->get("compensation_type");
        $post->phone = $request->get("phone");
        $post->city = $request->get("city");
        $post->state = $request->get("state");
        $post->work_experience = $request->get("years_of_experience");
        $post->location_address = $request->get("street_address");
        $post->job_preference = $request->get("job_preference");
        $post->city = $request->get("city");
        $post->state = $request->get("state");
        $post->date_of_birth = $request->get("date_of_birth");
        $post->guarantor_name = $request->get("guarantor_name");
        $post->guarantor_phone = $request->get("guarantor_phone");
        $post->guarantor_email = $request->get("guarantor_email");
        $post->guarantor_address = $request->get("guarantor_address");
        if (!empty($passport["filePath"]))
            $post->profile_image = $passport["filePath"] ?? null;
//        if (!empty($resume["filePath"]))
//            $post->resume = $resume["filePath"] ?? null;
        $post->update();


        $skills = explode(",", $request->get("skills"));

        if (count($skills) > 0) {
            foreach ($skills as $skill) {
                if (!ArtisanAssignedSkills::where("user_id", $id)->where("skills", $skill)->exists()) {
                    $artisan_skill = new ArtisanAssignedSkills();
                    $artisan_skill->user_id = $id;
                    $artisan_skill->skills = $skill;
                    $artisan_skill->save();
                } else {

                }

            }
        }

        return $utils->message("Success", "Update Successful", 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/candidate/upload-work-photos",
     *     summary="Upload multiple work photos",
     *     description="Uploads an array of work photos for the authenticated candidate.",
     *     operationId="uploadWorkPhotos",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 @OA\Property(
     *                     property="work_photos[]",
     *                     type="array",
     *                     description="Multiple work photo files",
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Photos uploaded successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Photos uploaded successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Something went wrong")
     *         )
     *     )
     * )
     */


    public function uploadPhotos(Request $request, Utils $utils)
    {
        // Validate the request
        $validator = $request->validate([
            'work_photos' => 'required|array',  // work_photos must be an array
            'work_photos.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048', // Validate each file is an image with max size of 2MB
        ]);




        // Ensure user is authenticated
        if (!$request->user()) {
            return $utils->message("Error", "Unauthorized Access", 400);
        }

        // Get the authenticated user's ID
        $user_id = $request->user()->id;

        // If work_photos is present, proceed with uploading
        if ($request->hasFile('work_photos')) {
            $workPhotos = $request->file('work_photos');  // This is an array of files
            $utils->uploadMultipleFiles($workPhotos, $user_id);  // Pass the files and user_id to the helper method
            return $utils->message("success", "photos uploaded", 200);
        }


        // If no photos are uploaded, return a success response
        return $utils->message("Success", "No photos uploaded", 200);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/candidate/upload-id-card",
     *     summary="Upload multiple work photos",
     *     description="Upload ID Card",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 @OA\Property(
     *                     property="id_card",
     *                     type="array",
     *                     description="Upload ID Card",
     *                     @OA\Items(
     *                         type="string",
     *                         format="binary"
     *                     )
     *                 ),
     *                 @OA\Property(
     *                    property="identity",
     *                    description="ID of the Candidate",
     *                    type="string",
     *                    example="30621741139635911741139635814230"
     *                  ),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Photos uploaded successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="ID Card uploaded successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Something went wrong")
     *         )
     *     )
     * )
     */


    public function uploadIDCard(Request $request, Utils $utils)
    {
        // Validate the request
        $validator = $request->validate([
            'id_card' => 'image|mimes:jpg,jpeg,png,gif|max:2048', // Validate each file is an image with max size of 2MB
        ]);

        // Ensure user is authenticated
        if (!$request->user()) {
            return $utils->message("Error", "Unauthorized Access", 400);
        }

        // Get the authenticated user's ID
        $user_id = $request->user()->id;


        // If work_photos is present, proceed with uploading
        if ($request->hasFile('id_card')) {
            $milliseconds = round(microtime(true) * 1000);
            $file = $request->file('id_card');
            $imageName = 'image_' . $milliseconds . '.' . $file->extension();
            $utils->uploadFile($imageName, $file,  "id_cards");
            User::where("id", $user_id)->update(["id_cards" => "id_cards/". $imageName]);
            return $utils->message("Success", "ID Card uploaded", 200);
        }


        // If no photos are uploaded, return a success response
        return $utils->message("success", "No photos uploaded", 200);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/candidate/delete/work-photos",
     *     summary="Delete Work Photo",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *       @OA\RequestBody(
     *           required=true,
     *           @OA\MediaType(
     *               mediaType="application/json",
     *               @OA\Schema(
     *                   type="object",
     *                   required={"identity"},
     *                   @OA\Property(
     *                       property="identity",
     *                       description="ID of the Candidate",
     *                       type="string",
     *                       example="30621741139635911741139635814230"
     *                   )
     *               )
     *           )
     *       ),
     *     @OA\Response(
     *         response="200",
     *         description="Work photo deleted successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="422",
     *         description="Validation error",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Function not found",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="500",
     *         description="Server error",
     *         @OA\JsonContent()
     *     )
     * )
     */

    public function deletePhoto(Request $request, Utils $utils)
    {
        $request->validate([
            "identity" => "required"
        ]);

        // Ensure user is authenticated
        if (!$request->user()) {
            return $utils->message("Error", "Unauthorized Access", 400);
        }

        $identity = $request->get("identity");

        if ( WorkPhotos::where("identity", $identity)->exists()){
            $data = WorkPhotos::where("identity", $identity)->first();
                if (Storage::disk('public')->exists($data->photos)) {
                    Storage::disk('public')->delete($data->photos);
                    $data = WorkPhotos::where("identity", $identity)->delete();

                    return response()->json([
                        'msg' => 'success',
                        'data' => "Photo Deleted Successfully."
                    ], 200);  // You can customize the HTTP status code (200 OK)
                }else{
                    return response()->json([
                        'msg' => 'Error',
                        'data' => "There was error deleting file"
                    ], 500);  // You can customize the HTTP status code (200 OK)
                }
        }else{

            return response()->json([
                'msg' => 'Error',
                'data' => "Work Photo Not Found"
            ], 404);  // You can customize the HTTP status code (200 OK)
        }

    }

    /**
     * @OA\Post(
     *     path="/api/v1/candidate/delete/id-card",
     *     summary="Delete Work Photo",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *       @OA\RequestBody(
     *           required=true,
     *           @OA\MediaType(
     *               mediaType="application/json",
     *               @OA\Schema(
     *                   type="object",
     *                   required={"identity"},
     *                   @OA\Property(
     *                       property="identity",
     *                       description="ID of the Candidate",
     *                       type="string",
     *                       example="30621741139635911741139635814230"
     *                   )
     *               )
     *           )
     *       ),
     *     @OA\Response(
     *         response="200",
     *         description="Work photo deleted successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="422",
     *         description="Validation error",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Function not found",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="500",
     *         description="Server error",
     *         @OA\JsonContent()
     *     )
     * )
     */

    public function deleteIDCard(Request $request, Utils $utils)
    {
        $request->validate([
            "identity" => "required"
        ]);

        // Ensure user is authenticated
        if (!$request->user()) {
            return $utils->message("Error", "Unauthorized Access", 400);
        }

        $identity = $request->get("identity");
        $user = User::where("identity", $identity)->firstOrFail();

        if (!empty($user->id_cards)){
            $res = $utils->deleteFileForMobile($user);
            if ($res){
                $data = User::where("identity", $identity)->update(["id_cards" => ""]);
                return response()->json([
                    'msg' => 'success',
                    'data' => "Photo Deleted Successfully."
                ], 200);  // You can customize the HTTP status code (200 OK)
            }else{
                return response()->json([
                    'msg' => 'Error',
                    'data' => "There was error deleting the file"
                ], 500);  // You can customize the HTTP status code (200 OK)
            }
        }else{

            return response()->json([
                'msg' => 'Error',
                'data' => "ID Card Not Found"
            ], 404);  // You can customize the HTTP status code (200 OK)
        }

    }

    public function uploadWorkPhotos($workPhotos, $id)
    {
        foreach ($workPhotos as $key => $workPhoto) {
            $milliseconds = round(microtime(true) * 1000);
            $fileName = $workPhoto->getClientOriginalName();
            $imageName = 'image_' . $milliseconds . '.' . $workPhoto->extension();;
            $utils = new Utils();
            $workPhotoPath =  $utils->UploadFile($imageName, $workPhoto, "work_photos");
            $workPhotos = new WorkPhotos();
            $workPhotos->name = substr($fileName, 0, -3);
            $workPhotos->photos = $workPhotoPath["filePath"];
            $workPhotos->identity = CommonHelpers::generateCramp("user");
            $workPhotos->user_id = $id;
            $workPhotos->save();
        }
    }


    /**
     * @OA\Get(
     *     path="/api/v1/candidate/notifications",
     *     summary="Candidate notification",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(
     *         response="200",
     *         description="Candidate Notification",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="msg",
     *                 type="string",
     *                 example="success"
     *             ),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=12),
     *                     @OA\Property(property="user_id", type="integer", example=9973),
     *                     @OA\Property(property="title", type="string", example="Artisanoga - New Job Alert"),
     *                     @OA\Property(property="body", type="string", example="Tailor was posted"),
     *                     @OA\Property(property="status", type="integer", example=0),
     *                     @OA\Property(property="created_at", type="string", format="date-time", example="2025-02-18T14:25:19.000000Z"),
     *                     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-02-18T14:25:19.000000Z")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response="422",
     *         description="Validation error",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Function not found",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="500",
     *         description="Server error",
     *         @OA\JsonContent()
     *     )
     * )
     */

    public function notification(Request $request, Utils $utils)
    {

        try{

            $notifications = Notifications::orderBy("id", "DESC")->get();

            return response()->json([
                'msg' => 'success',
                'data' => $notifications
            ], 200);  // You can customize the HTTP status code (200 OK)
        }catch (\Exception $exception){
            return response()->json([
                'msg' => 'success',
                'data' => $exception->getMessage()
            ], 400);  // You can customize the HTTP status code (200 OK)

        }

    }



    /**
     * @OA\get(
     *     path="/api/v1/candidate/notify-candidate",
     *     summary="Candidate' Notifications",
     *      tags={"Candidate"},
     *     @OA\Response(
     *         response="200",
     *         description="Notifications",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Function not found",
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
    public function notify(Request $request, Utils $utils)
    {
//        $credentialPath = storage_path("credentials.json");
//        $factory = (new Factory())->withServiceAccount($credentialPath);
//        $messaging = $factory->createMessaging();

        try {
            // Ensure user is authenticated
            if (!$request->user()) {
                return $utils->message("Error", "Unauthorized Access", 400);
            }


//            $deviceTokens = [
//                'c57UdL5qS3ikg0NH4EnTWQ:APA91bFVckp48TnZAHhhPaQhNJXkt9SkrKde1XNdw7lwYuzh7mm6uF09DjTpcoM3rj0SYb37a-tiVGZBcCdKWNiZxdcFuM7jUxMbT9AzEaC6ODxUPsGmhFE',
//            ];
//            $deviceToken = "c57UdL5qS3ikg0NH4EnTWQ:APA91bFVckp48TnZAHhhPaQhNJXkt9SkrKde1XNdw7lwYuzh7mm6uF09DjTpcoM3rj0SYb37a-tiVGZBcCdKWNiZxdcFuM7jUxMbT9AzEaC6ODxUPsGmhFE";
//            $title = "Test Notification";
//            $message = "Hello, this is a test notification.";
//
//            $firebaseNotificationController = new FirebaseNotificationController($messaging);
//        return    $response = $firebaseNotificationController->sendPushNotification($deviceToken, $title, $message);


            $notifications = DB::table('notifications')
                ->join('employer_jobs', 'notifications.job_id', '=', 'employer_jobs.id') // Join invoices with employer_jobs
                ->where('invoices.user_id', $request->user()->id) // Filter invoices by the logged-in user
                ->orderBy("invoices.id", "DESC")
                ->select(
                    'invoices.id',
                    'invoices.status AS invoice_status',
                    'invoices.amount',
                    'invoices.identity AS invoice_identity',
                    'employer_jobs.identity AS job_identity',
                    'employer_jobs.job_title AS job_title',
                    'users.profile_image AS image'
                )
                ->get();

            return $utils->message("success", $notifications, 200);
        }catch (\Exception $exception){
            return $utils->message("success", $exception->getMessage(), 400);

        }
    }


    /**
     * @OA\Post(
     *     path="/api/v1/candidate/get-profile",
     *     summary="Get Profile of the Candidate",
     *     tags={"Candidate"},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *              mediaType="application/json",
     *              @OA\Schema(
     *                  type="object",
     *                  required={"user_identity"},
     *                  @OA\Property(
     *                      property="user_identity",
     *                      description="ID of the Candidate",
     *                      type="string",
     *                      example="30621741139635911741139635814230"
     *                  )
     *              )
     *          )
     *      ),
     *     @OA\Response(
     *         response="200",
     *         description="Profile updated successfully",
     *         @OA\JsonContent()
     *     ),
     *     @OA\Response(
     *         response="404",
     *         description="Function not found",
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
    public function getProfiles(Request $request, Utils $utils)
    {
        $request->validate([
            "user_identity" => "required"
        ]);

        $host = \Illuminate\Support\Facades\Request::getHost();
        $baseUrl =  "https://". $host . "/storage/";
        $identity = $request->get("user_identity");

        if(!\App\Models\Mobile\User::where("identity", $identity)->exists())
            return $utils->message("success", "User Not Found", 200);

        try {
            $profiles = $utils->getCandidateProfile($identity);
            $employer_reviews = CustomerRating::join('users', 'customer_ratings.user_id', '=', 'users.identity')
                                ->where('customer_ratings.user_id', $identity)
                                ->select(
                                    'customer_ratings.fullname',
                                    'customer_ratings.rating',
                                    'customer_ratings.created_at',
                                    'customer_ratings.review',
                                    DB::raw("IFNULL(CONCAT('$baseUrl', users.profile_image), 'https://$host:8050/image/man.jpg') AS profile_image")
                                )
                                ->get();

            $user = User::where("identity", $identity)->first();
            $employer_ratings = ArtisanAssignedSkills::with("employerRating")->where("user_id", $user->id)->get();

            // Check if profile is null
            if (!$profiles) {
                return $utils->message("error", "Profile not found", 404);
            }
            $data = [
                "passport" => !empty($profiles->profile_image) ?  $baseUrl . "". $profiles->profile_image : "",
                "resume" =>  !empty($profiles->resume) ? $baseUrl . "" .  $profiles->resume : "",
                "profiles" => $profiles,
                "employer_feedback" => $employer_reviews,
                "employer_rating" => $employer_ratings
            ];
            return $utils->message("success", $data, 200);
        }catch (\Exception $exception){
            return $utils->message("success", $exception->getMessage(), 400);

        }
    }


    /**
     * @OA\Post(
     *     path="/api/v1/candidate/get-employer-feed-back",
     *     summary="Apply for a Job",
     *     security={{"sanctum": {}}},
     *     tags={"Candidate"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"job_id"},
     *                 @OA\Property(
     *                     property="job_id",
     *                     description="ID of the Job",
     *                     type="string",
     *                     example="37"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Job application submitted successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function getFeedback(Request $request, Utils $utils)
    {
        $request->validate([
            "job_id" => "required"
        ]);
        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        if(!EmployerJobs::where("id", $request->get("job_id"))->exists())
            return $utils->message("Error", "Job Not Found", 404);

        $user_id = $utils->getUserId($request->user());

        $employer_reviews = CustomerRating::where("user_id", $user_id)->get();
        try {

            $employer_ratings = ArtisanAssignedSkills::with("employerRating")->where("user_id", $user_id)->get();
            $host = \Illuminate\Support\Facades\Request::getHost();

            $data = [
                "passport" => !empty($profiles->profile_image) ?  "http://". $host . ":8050/storage/". $profiles->profile_image : "",
                "resume" =>  !empty($profiles->resume) ? "http://". $host . ":8050/storage/". $profiles->resume : "",
                "profiles" => $profiles,
                "employer_feedback" => $employer_reviews,
                "employer_rating" => $employer_ratings
            ];
            return $utils->message("success", $data, 200);
        }catch (\Exception $exception){
            return $utils->message("success", $exception->getMessage(), 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/v1/candidate/job/apply",
     *     summary="Apply for a Job",
     *     security={{"sanctum": {}}},
     *     tags={"Candidate"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"job_id"},
     *                 @OA\Property(
     *                     property="job_id",
     *                     description="ID of the Job",
     *                     type="string",
     *                     example="37"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Job application submitted successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function saveApplication(Request $request, Utils $utils)
    {
        $request->validate([
            "job_id" => "required"
        ]);
        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        if(!EmployerJobs::where("id", $request->get("job_id"))->exists())
            return $utils->message("Error", "Job Not Found", 404);

        $user_id = $utils->getUserId($request->user());
        $job_id = $request->job_id;
        $employer_id  =  EmployerJobs::where('id', $job_id)->value('user_id');
        $job_merging = new JobMerging();
        $job_merging->user_id = $user_id;
        $job_merging->employer_id = $employer_id;
        $job_merging->identity =  CommonHelpers::generateCramp("job");
        $job_merging->status = 2;
        $job_merging->approved = 0;
        $full_name = User::where("id", $request->get("user_id"))->value("full_name");
        $details = [
            "full_name" => $full_name,
            "job" => EmployerJobs::where("id", $request->get("job_id"))->value("job_title")
        ];
        $to_name = "Recruitment Teams";
        $to_email = "artisanogaltd@gmail.com";
        $details = [
            "full_name" => $full_name   ,
            "job" => EmployerJobs::where("id", $request->get("job_id"))->value("job_title")
        ];

        if(JobMerging::where("user_id", $request->get("user_id"))->where("job_id", $request->job_id)->count() > 0){
            return $utils->message("error", "You have already applied", 400);

        }else{
            $job_merging->job_id = $request->job_id;
            $job_merging->save();

            $utils->candidateAssessmentLog($user_id, $job_id, $employer_id, $job_merging->id, 0);

            return $utils->message("msg", $job_merging, 200);

        }
    }


    /**
     * @OA\Get   (
     *     path="/api/v1/candidate/profile/experience",
     *     summary="Get All Candidate Jobs",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(response="200", description="Profile updated successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation error", @OA\JsonContent())
     * )
     */
    public function getExperience(Request $request, Utils $utils): JsonResponse
    {

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());
        $education = Experience::where("user_id", $user_id)->get();
        return $utils->message("Success", $education, 200);

    }

    /**
     * @OA\Get   (
     *     path="/api/v1/candidate/profile/work-photos",
     *     summary="Get All Candidate Work Photos",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(response="200", description="Profile updated successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation error", @OA\JsonContent())
     * )
     */
    public function getWorkPhotos(Request $request, Utils $utils): JsonResponse
    {

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());
        $workPhotos = WorkPhotos::where("user_id", $user_id)->get();
        $host = \Illuminate\Support\Facades\Request::getHost();
        foreach ($workPhotos as $workPhoto) {
            $workPhoto->photo_url = $host ."/storage/" . $workPhoto->photos;
        }
        return $utils->message("success", $workPhotos, 200);

    }


    /**
     * @OA\Post(
     *     path="/api/v1/candidate/profile/experience/add",
     *     summary="Add New Experience",
     *     security={{"sanctum": {}}},
     *     tags={"Candidate"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"title", "role", "service_description", "start_year", "year_end"},
     *                 @OA\Property(
     *                     property="user_id",
     *                     description="Identity of the user",
     *                     type="string",
     *                     example="123"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     description="Title",
     *                     type="string",
     *                     example="Software Engineer"
     *                 ),
     *                 @OA\Property(
     *                     property="role",
     *                     description="Candidate Role",
     *                     type="string",
     *                     example="Backend Developer"
     *                 ),
     *                 @OA\Property(
     *                     property="service_description",
     *                     description="Candidate Job Description",
     *                     type="string",
     *                     example="Developed APIs and managed database optimization."
     *                 ),
     *                 @OA\Property(
     *                     property="start_year",
     *                     description="Job Start Year",
     *                     type="string",
     *                     example="2020"
     *                 ),
     *                 @OA\Property(
     *                     property="phone",
     *                     description="Phone number of the Employer",
     *                     type="string",
     *                     example="909303930302"
     *                 ),
     *                 @OA\Property(
     *                     property="ig_handle",
     *                     description="IG Handle of the employer",
     *                     type="string",
     *                     example="909303930302"
     *                 ),
     *                 @OA\Property(
     *                     property="year_end",
     *                     description="Job Year End",
     *                     type="string",
     *                     example="2023"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Experience Added Successfully.", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function addNewExperience(Request $request, Utils $utils): JsonResponse
    {

        $request->validate([
            "user_id" => "required",
            "company_name" => "required",
            "role" => "required",
            "responsibilities" => "required",
            "start_year" => "required",
            "year_end" => "required",
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());

        if(!User::where("id", $user_id)->exists())
            return $utils->message("Error", "User Not Found", 404);

        $post = new Experience;
        $post->user_id = $user_id;
        $post->title = $request->company_name;
        $post->purpose = $request->role;
        $post->desc = $request->responsibilities;
        $post->start_year = $request->start_year;
        $post->phone = $request->phone;
        $post->ig_handle = $request->ig_handle;
        $post->identity =  \App\Helpers\CommonHelpers::generateCramp('logs');
        $post->verified = 0;
        $post->end_year = $request->year_end;
        $post->save();
        return $utils->message("Success", "Experience Added Successfully.", 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/candidate/profile/experience/update",
     *     summary="Add New Experience",
     *     security={{"sanctum": {}}},
     *     tags={"Candidate"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"identity", "title", "role", "description", "start_year", "year_end"},
     *                 @OA\Property(
     *                     property="identity",
     *                     description="identity",
     *                     type="string",
     *                     example="30671754404058771754404058032868"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     description="Title",
     *                     type="string",
     *                     example="Software Engineer"
     *                 ),
     *                 @OA\Property(
     *                     property="role",
     *                     description="Candidate Role",
     *                     type="string",
     *                     example="Backend Developer"
     *                 ),
     *                 @OA\Property(
     *                     property="description",
     *                     description="Candidate Job Description",
     *                     type="string",
     *                     example="Developed APIs and managed database optimization."
     *                 ),
     *                 @OA\Property(
     *                     property="start_year",
     *                     description="Job Start Year",
     *                     type="string",
     *                     example="2020"
     *                 ),
     *                 @OA\Property(
     *                     property="end_year",
     *                     description="Job Year End",
     *                     type="string",
     *                     example="2023"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Experience Added Successfully.", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function updateExperience(Request $request, Utils $utils): JsonResponse
    {

        $request->validate([
            "identity" => "required",
            "title" => "required",
            "role" => "required",
            "description" => "required",
            "start_year" => "required",
            "end_year" => "required",
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());

        if(!User::where("id", $user_id)->exists())
            return $utils->message("Error", "User Not Found", 404);


        if (!Experience::where("identity", $request->get("identity"))->where("user_id", $user_id)->exists())
            return $utils->message("Error", "Not allowed to edit this Experience", 400);


        $post = Experience::where("identity", $request->get("identity"))->where("user_id", $user_id)->first();
        $post->title = $request->title;
        $post->purpose = $request->role;
        $post->desc = $request->description;
        $post->start_year = $request->start_year;
        $post->end_year = $request->end_year;
        $post->save();
        return $utils->message("success", "Experience Updated Successfully.", 200);

    }


    /**
     * @OA\Post(
     *     path="/api/v1/candidate/profile/experience/delete",
     *     summary="Add New Experience",
     *     security={{"sanctum": {}}},
     *     tags={"Candidate"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"identity"},
     *                 @OA\Property(
     *                     property="identity",
     *                     description="Identity of Experience",
     *                     type="string",
     *                     example="30631751713662691751"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Experience deleted Successfully.", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function deleteExperience(Request $request, Utils $utils): JsonResponse
    {

        $request->validate([
            "identity" => "required"
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());

        if(!User::where("id", $user_id)->exists())
            return $utils->message("Error", "User Not Found", 404);

        if (!Experience::where("identity", $request->get("identity"))->exists())
            return $utils->message("Error", "Experience Not Found", 404);

        if (!Experience::where("identity", $request->get("identity"))->where("user_id", $user_id)->exists())
            return $utils->message("Error", "Not allowed to Delete this experience", 404);

        $post = Experience::where("identity", $request->get("identity"))->where("user_id", $user_id)->first();
        $post->delete();
        return $utils->message("Success", "Experience Deleted Successfully.", 200);

    }


    /**
     * @OA\Post(
     *     path="/api/v1/candidate/profile/awards/delete",
     *     summary="Add New Awards",
     *     security={{"sanctum": {}}},
     *     tags={"Candidate"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"identity"},
     *                 @OA\Property(
     *                     property="identity",
     *                     description="Identity of Experience",
     *                     type="string",
     *                     example="30631751713662691751"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Experience deleted Successfully.", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function deleteAwards(Request $request, Utils $utils): JsonResponse
    {

        $request->validate([
            "identity" => "required"
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());

        if(!User::where("id", $user_id)->exists())
            return $utils->message("Error", "User Not Found", 404);

        if (!AwardsAndCertificates::where("identity", $request->get("identity"))->exists())
            return $utils->message("Error", "Award/Certificate Not Found", 404);

        if (!AwardsAndCertificates::where("identity", $request->get("identity"))->where("user_id", $user_id)->exists())
            return $utils->message("Error", "Not allowed to Delete this Award/Certificate", 404);

        $post = AwardsAndCertificates::where("identity", $request->get("identity"))->where("user_id", $user_id)->first();
        $post->delete();
        return $utils->message("Success", "Award/Certification Deleted Successfully.", 200);

    }


    /**
     * @OA\Get     (
     *     path="/api/v1/candidate/profile/awards",
     *     summary="Get Candidate Awards",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(response="200", description="Get Candidate Awards", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent()),
     *     )
     **/
    public function getAwards(Request $request, Utils $utils): JsonResponse
    {

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);
        $user_id = $utils->getUserId($request->user());
        $awards = AwardsAndCertificates::where("user_id",$user_id)->get();
        $host = \Illuminate\Support\Facades\Request::getHost();

        foreach ($awards as $award) {
            $award->certificate_url = $host ."/storage/" . $award->certificate;
        }
        return $utils->message("Success", $awards, 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/candidate/profile/awards/add",
     *     summary="Add New Award",
     *     security={{"sanctum": {}}},
     *     tags={"Candidate"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"title", "image"},
     *                 @OA\Property(
     *                     property="title",
     *                     description="Title of the Award/Certificate",
     *                     type="string",
     *                     example="Best Software Engineer"
     *                 ),
     *                 @OA\Property(
     *                     property="image",
     *                     description="Award/Certificate Image file",
     *                     type="string",
     *                     format="binary"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Award Added Successfully.", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */


    public function addNewAward(Request $request, Utils $utils): JsonResponse
    {
        $request->validate([
            "title" => "required",
            "image" => "required"
        ]);


        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());
        if(!\App\Models\Mobile\User::where("id", $user_id)->exists())
            return $utils->message("Error", "User Not Found", 404);

        $file = $request->file("image");
        $milliseconds = round(microtime(true) * 1000);
        $imageName = 'image_' . $milliseconds . '.' . $file->extension();;
        $utils = new Utils();
        $certificate =   $utils->UploadFile($imageName, $file, "certificate");
        $post = new \App\Models\Mobile\AwardsAndCertificates;
        $post->user_id = $user_id;
        $post->title = $request->title;
        $post->certificate = $certificate["filePath"];
        $post->identity =  \App\Helpers\CommonHelpers::generateCramp('logs');
        $post->save();

        return $utils->message("Success", $post, 200);

    }


    /**
     * @OA\Post(
     *     path="/api/v1/candidate/profile/award/update",
     *     summary="Add New Award",
     *     security={{"sanctum": {}}},
     *     tags={"Candidate"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"identity"},
     *                 @OA\Property(
     *                     property="identity",
     *                     description="Identity of the award",
     *                     type="string",
     *                     example="30631751716083211751"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     description="Title",
     *                     type="string",
     *                     example="Software Engineer"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Award Added Successfully.", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function updateAwards(Request $request, Utils $utils): JsonResponse
    {
        $request->validate([
            "title" => "required",
            "identity" => "required"
        ]);


        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());

        if(!User::where("id", $user_id)->exists())
            return $utils->message("Error", "User Not Found", 404);

        if(!User::where("id", $user_id)->exists())
            return $utils->message("Error", "User Not Found", 404);

        if (!AwardsAndCertificates::where("identity", $request->get("identity"))->where("user_id", $user_id)->exists())
            return $utils->message("Error", "You can't update this Award", 400);

        $post = AwardsAndCertificates::where("identity", $request->get("identity"))->where("user_id", $user_id)->first();
        $post->title = $request->title;
        $post->update();

        return $utils->message("success", $post, 200);

    }


    /**
     * @OA\Get   (
     *     path="/api/v1/candidate/profile/education",
     *     summary="Get All Candidate Jobs",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(response="200", description="Profile updated successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation error", @OA\JsonContent())
     * )
     */

    public function getEducation(Request $request, Utils $utils): JsonResponse
    {

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());
        $education = Education::where("user_id", $user_id)->get();
        return $utils->message("success", $education, 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/candidate/profile/education/add",
     *     summary="Add New Education",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"user_id", "title", "course_name", "service_description", "year"},
     *                 @OA\Property(
     *                     property="school_name",
     *                     description="lasutech",
     *                     type="string",
     *                     example="lasutech"
     *                 ),
     *                 @OA\Property(
     *                     property="course_name",
     *                     description="Name of the course",
     *                     type="string",
     *                     example="Computer Science"
     *                 ),
     *                 @OA\Property(
     *                     property="degree",
     *                     description="Description of the education or course",
     *                     type="string",
     *                     example="B.sc"
     *                 ),
     *                 @OA\Property(
     *                     property="year",
     *                     description="Year of completion or attendance",
     *                     type="string",
     *                     example="2023"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Education Added Successfully.", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function addNewEducation(Request $request, Utils $utils): JsonResponse
    {

        $request->validate([
            "school_name" => "required",
            "course_name" => "sometimes",
            "degree" => "required",
            "year" => "required",
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());
        $post = new Education();
        $post->user_id = $user_id;
        $post->title = $request->school_name;
        $post->purpose = $request->course_name;
        $post->degree = $request->degree;
        $post->identity =  \App\Helpers\CommonHelpers::generateCramp('logs');
        $post->year = $request->year;
        $post->save();

        return $utils->message("success", "Education Added Successfully.", 200);

    }
    /**
     * @OA\Post(
     *     path="/api/v1/candidate/profile/education/update",
     *     summary="Add New Education",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"identity", "title", "course_name", "service_description", "year"},
     *                 @OA\Property(
     *                     property="identity",
     *                     description="Identity of the user",
     *                     type="string",
     *                     example="30631751712767451751"
     *                 ),
     *                 @OA\Property(
     *                     property="school_name",
     *                     description="lasutech",
     *                     type="string",
     *                     example="Bachelor of Science in Computer Science"
     *                 ),
     *                 @OA\Property(
     *                     property="course_name",
     *                     description="Name of the course",
     *                     type="string",
     *                     example="Data Structures and Algorithms"
     *                 ),
     *                 @OA\Property(
     *                     property="degree",
     *                     description="Description of the education or course",
     *                     type="string",
     *                     example="Comprehensive program focused on software development and computer systems."
     *                 ),
     *                 @OA\Property(
     *                     property="year",
     *                     description="Year of completion or attendance",
     *                     type="string",
     *                     example="2023"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Education Added Successfully.", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function updateEducation(Request $request, Utils $utils): JsonResponse
    {

        $request->validate([
            "identity" => "required",
            "school_name" => "required",
            "course_name" => "required",
            "degree" => "required",
            "year" => "required",
        ]);
        $user_id = $utils->getUserId($request->user());

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        if (!Education::where("identity", $request->get("identity"))->where("user_id", $user_id)->exists())
            return $utils->message("Error", "You can't update this Education", 400);

        $post = Education::where("identity", $request->get("identity"))->where("user_id", $user_id)->first();
        $post->title = $request->school_name;
        $post->purpose = $request->course_name;
        $post->degree = $request->degree;
        $post->year = $request->year;
        $post->update();

        return $utils->message("success", "Education Updated Successfully.", 200);

    }

    /**
     * @OA\Post(
     *     path="/api/v1/candidate/profile/education/delete",
     *     summary="Add New Education",
     *     tags={"Candidate"},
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
     *                     description="Identity of education",
     *                     type="string",
     *                     example="123"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Education Added Successfully.", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not Found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server Error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation Error", @OA\JsonContent())
     * )
     */

    public function deleteEducation(Request $request, Utils $utils): JsonResponse
    {


        $request->validate([
            "identity" => "required"
        ]);

        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());

        if(!User::where("id", $user_id)->exists())
            return $utils->message("Error", "User Not Found", 404);

        if (!Education::where("identity", $request->get("identity"))->exists())
            return $utils->message("Error", "Experience Not Found", 404);

        if (!Education::where("identity", $request->get("identity"))->where("user_id", $user_id)->exists())
            return $utils->message("Error", "Not allowed to Delete this education", 404);

        $user_id = $utils->getUserId($request->user());
        $post = Education::where("identity", $request->get("identity"))->where("user_id", $user_id)->first();
        $post->delete();

        return $utils->message("Success", "Education Deleted Successfully.", 200);

    }

    /**
     * @OA\Post  (
     *     path="/api/v1/candidate/applied-jobs",
     *     summary="Get All Candidate Jobs",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"approved"},
     *                 @OA\Property(
     *                     property="approved",
     *                     type="integer",
     *                     description="0 = applied, 1 = interviewing, 2 = rejected, 6 = disqualified else Accepted",
     *                     example=1
     *                 ),
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Profile updated successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation error", @OA\JsonContent())
     * )
     */

    public function appliedJobs(Request $request, Utils $utils): JsonResponse
    {
        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());
        $approved = $request->get("approved");

        $jobs = DB::table('job_mergings')
            ->leftJoin('employer_jobs', 'job_mergings.job_id', '=', 'employer_jobs.id') // Join job_mergings and employer_jobs
            ->leftJoin('users', 'employer_jobs.user_id', '=', 'users.id') // Explicitly join the users table
            ->where('job_mergings.user_id', $user_id)
            ->where('job_mergings.approved', $approved)
            ->orderByDesc('job_mergings.created_at')
            ->get([
                'employer_jobs.id',
                'job_mergings.user_id',
                'employer_jobs.job_title',
                'employer_jobs.job_description',
                'employer_jobs.basic_salary',
                'employer_jobs.industry',
                'employer_jobs.created_at',
                'employer_jobs.work_type',
                'users.profile_image', // Make sure this exists in the 'users' table
                'employer_jobs.status'
            ]);

        return $utils->message("Success", $jobs, 200);
    }

    /**
     * @OA\Post  (
     *     path="/api/v1/assign-recruiter-to-job",
     *     summary="Get All Candidate Jobs",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 type="object",
     *                 @OA\Property(
     *                     property="recruiter_id",
     *                     type="integer",
     *                     description="Recruiter ID",
     *                     example=1
     *                 ),
     *                 @OA\Property(
     *                     property="job_id",
     *                     type="integer",
     *                     description="Job ID",
     *                     example=1
     *                 ),
     *             )
     *         )
     *     ),
     *     @OA\Response(response="200", description="Profile updated successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation error", @OA\JsonContent())
     * )
     */

    public function assignRecruiterToJob(Request $request, Utils $utils): JsonResponse
    {
        EmployerJobs::where("id", $request->get("job_id"))->update(["recruiter_id" => $request->get("recruiter_id")]);

        return $utils->message("Success", "Recruiter Assigned Successfully.", 200);
    }


    /**
     * @OA\Get   (
     *     path="/api/v1/candidate/jobs-for-you",
     *     summary="Get All Candidate Jobs",
     *     tags={"Candidate"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(response="200", description="Profile updated successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation error", @OA\JsonContent())
     * )
     */
    public function jobsForYou(Request $request, Utils $utils): JsonResponse
    {
        if (!$request->user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $user_id = $utils->getUserId($request->user());
        $approved = $request->get("approved");
        $host = \Illuminate\Support\Facades\Request::getHost();
        $baseUrl = "http://". $host . ":8050/storage/";

        $jobs = DB::table('job_mergings')
            ->leftJoin('employer_jobs', function($join)
            {
                $join->on('job_mergings.job_id', '=', 'employer_jobs.id');
            })
            ->leftJoin('users', function($join)
            {
                $join->on('job_mergings.employer_id', '=', 'users.id');
            })
            ->leftJoin('recruiters', function($join)
            {
                $join->on('employer_jobs.recruiter_id', '=', 'recruiters.id');
            })
            ->where('job_mergings.user_id', '=', $user_id)
            ->orderBy("job_mergings.created_at", "DESC")
            ->get([
                "employer_jobs.id AS employer_id",
                "employer_jobs.job_title",
                "employer_jobs.industry",
                "employer_jobs.url AS job_url",
                "employer_jobs.created_at",
                "employer_jobs.identity as job_identity",
                "job_mergings.identity",
                "job_mergings.user_id",
                "job_mergings.id as job_merging_id",
                "job_mergings.approved",
                "recruiters.url as recruiter_url",
                "recruiters.name",
                "users.full_name",
                "employer_jobs.recruiter_id",
                'employer_jobs.id',
                'job_mergings.user_id',
                'employer_jobs.job_description',
                'employer_jobs.basic_salary',
                'employer_jobs.work_type',
                'employer_jobs.status',
                DB::raw("CONCAT('$baseUrl', users.profile_image) AS profile_image"),
                'employer_jobs.created_at'
            ]);

        return $utils->message("Success", $jobs, 200);
    }


    /**
     * @OA\Get   (
     *     path="/api/v1/get-recruiters",
     *     summary="Get All Candidate Jobs",
     *     @OA\Response(response="200", description="Profile updated successfully", @OA\JsonContent()),
     *     @OA\Response(response="404", description="Function not found", @OA\JsonContent()),
     *     @OA\Response(response="500", description="Server error", @OA\JsonContent()),
     *     @OA\Response(response="422", description="Validation error", @OA\JsonContent())
     * )
     */
    public function getRecruiters(Request $request, Utils $utils): JsonResponse
    {
        return $utils->message("Success", Recruiters::all(), 200);
    }
}
