<?php

namespace App\Utils;


use App\Events\NewMessageSent;
use App\Helpers\CommonHelpers;
use App\Helpers\Constants;
use App\Models\ArtisansAssignmentLogs;
use App\Models\ChatMessage;
use App\Models\Mobile\ClientBankTransfers;
use App\Models\Mobile\CustomerRating;
use App\Models\Mobile\EmployerJobs;
use App\Models\Mobile\Invoices;
use App\Models\Mobile\JobMerging;
use App\Models\Mobile\SkillAssessmentAverage;
use App\Models\Mobile\SkillAssessmentForArtisan;
use App\Models\Mobile\User;
use App\Models\WorkPhotos;
use Carbon\Carbon;
use http\Env\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Constraint\Count;

class Utils
{

    public function uploadMultipleFiles($file, $folderName)
    {
            $milliseconds = round(microtime(true) * 1000);
            $imageName = 'image_' . $milliseconds . '.' . $file->extension();;
            return  $this->UploadFile($imageName, $file, $folderName);

    }

    public function countFieldRecruiterStatsWithoutDate($field_recruiter_id, $job_status)
    {

        return  ArtisansAssignmentLogs::join('users', 'artisans_assignment_log.artisan_id', '=', 'users.id')
                    ->join("employer_jobs", "artisans_assignment_log.job_id", "=", "employer_jobs.id")
                    ->join("agent_candidates", "artisans_assignment_log.artisan_id", "=", "agent_candidates.candidate_id")
                    ->where(function ($query) use ($job_status, $field_recruiter_id) {
                        $query->where("artisans_assignment_log.approved", $job_status);
                        $query->where("agent_candidates.agent_id", $field_recruiter_id);// Replace with dynamic range if needed

                    })
                    ->orderBy("artisans_assignment_log.id", "DESC")
                    ->count('artisans_assignment_log.id');
    }
    public function countFieldRecruiterTodayStats($field_recruiter_id, $job_status)
    {

        return \App\Models\ArtisansAssignmentLogs::join('users', 'artisans_assignment_log.artisan_id', '=', 'users.id')
                    ->join("agent_candidates", "artisans_assignment_log.artisan_id", "=", "agent_candidates.candidate_id")
                    ->where("agent_candidates.agent_id", $field_recruiter_id)
                    ->where("artisans_assignment_log.approved", $job_status)
                    ->where("artisans_assignment_log.updated_at", Carbon::today())
                    ->count('artisans_assignment_log.id');
    }
    public function countFieldRecruiterStats($field_recruiter_id, $job_status, $start_date, $end_date)
    {

        return \App\Models\ArtisansAssignmentLogs::join('users', 'artisans_assignment_log.artisan_id', '=', 'users.id')
                    ->join("agent_candidates", "artisans_assignment_log.artisan_id", "=", "agent_candidates.candidate_id")
                    ->where("agent_candidates.agent_id", $field_recruiter_id)
                    ->where("artisans_assignment_log.approved", $job_status)
                    ->whereBetween('artisans_assignment_log.updated_at', [$start_date, $end_date])
                    ->count('artisans_assignment_log.id');
    }
    public function countGeneralStats($job_status, $start_date, $end_date)
    {

        return \App\Models\ArtisansAssignmentLogs::join('users', 'artisans_assignment_log.artisan_id', '=', 'users.id')

                    ->join("agent_candidates", "artisans_assignment_log.artisan_id", "=", "agent_candidates.candidate_id")
                    ->where("artisans_assignment_log.approved", $job_status)
                    ->whereBetween('artisans_assignment_log.updated_at', [$start_date, $end_date])
                    ->count('artisans_assignment_log.id');
    }
    public function countTodayGeneralStats($job_status)
    {

        return \App\Models\ArtisansAssignmentLogs::join('users', 'artisans_assignment_log.artisan_id', '=', 'users.id')

                    ->join("agent_candidates", "artisans_assignment_log.artisan_id", "=", "agent_candidates.candidate_id")
                    ->where("artisans_assignment_log.approved", $job_status)
                    ->where("artisans_assignment_log.updated_at", Carbon::today())
                    ->count('artisans_assignment_log.id');
    }
    public function todayCountStatus($field_recruiter_id, $job_status)
    {

        $today = Carbon::today();
        return DB::table('agent_candidates')
        ->join('users', 'users.id', '=', 'agent_candidates.candidate_id')
        ->join('job_mergings', 'users.id', '=', 'job_mergings.user_id')
        ->where('agent_candidates.agent_id', $field_recruiter_id)
        ->where('job_mergings.approved', $job_status)
        ->whereDate('job_mergings.updated_at', $today)
        ->count();

    }
    public function sendNotificationToOther(ChatMessage $chatMessage)
    {
//        $chatId = $chatMessage->chat_id;

        broadcast(new NewMessageSent($chatMessage))->toOthers();
    }

    public function getCandidateProfile($id){

        if (SkillAssessmentAverage::where(""))
        $profile =  User::where("identity", $id)->orWhere("id", $id)
            ->with([
                "awardsAndCertificates",
                'artisanAssignedSkills',
                'education',
                'experience',
                'customerRating',
                'SkillAssessmentAverage'
            ])->firstOrFail();

        return $profile;
    }
    public function createCustomerRating($name, $email, $review, $candidate_identity)
    {

        if (!empty($review)){
            $customerRating = new CustomerRating();
            $customerRating->fullname =  $name;
            $customerRating->email = $email;
            $customerRating->review = $review;
            $customerRating->user_id = $candidate_identity;
            $customerRating->save();
        }
    }
    public function updateJobMergingTable($job_id, $user_id, $approve_number)
    {
        JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->update(["approved" => $approve_number]);
    }
    public function candidateAssessmentLog($user_id, $job_id, $employer_id, $job_merging_id, $approve_number)
    {
        if (!ArtisansAssignmentLogs::where("artisan_id", $user_id)->where("job_id", $job_id)->where("employer_id", $employer_id)->where("approved", $approve_number)->exists()){
            $assignmentLogs = new ArtisansAssignmentLogs();
            $assignmentLogs->artisan_id = $user_id;
            $assignmentLogs->job_id = $job_id;
            $assignmentLogs->employer_id = $employer_id;
            $assignmentLogs->recruiter_id = 1;
            $assignmentLogs->job_merging_id = $job_merging_id;
            $assignmentLogs->approved = $approve_number;
            $assignmentLogs->identity =  CommonHelpers::generateCramp("logs");
            $assignmentLogs->save();
        }
    }
    public function rateArtisan($user_id, $employer_id, $skill_id, $rating, $key, $skills)
    {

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
        $no_of_employer = $no_of_employer_from_db + 1;
        $average = $total/$no_of_employer * 10;

        if(SkillAssessmentAverage::where("user_id", $user_id)->where("skill_id", $skills[$key])->count() <= 0){

            $skill_average = new SkillAssessmentAverage();
            $skill_average->user_id = $user_id;
            $skill_average->skill_id = $skills[$key];
            $skill_average->total = $total;
            $skill_average->employer_id = $employer_id;
            $skill_average->skill_type = "SS";
            $skill_average->average = $average;
            $skill_average->no_of_employers = $no_of_employer;
            return    $skill_average->save();
        }else{

            $skillAssessment =  SkillAssessmentAverage::where("user_id", $user_id)->where("skill_id",  $skills[$key])->firstOrFail();
            $skillAssessment->total = $total;
            $skillAssessment->average = $average;
            $skillAssessment->no_of_employers = $no_of_employer;
            return $skillAssessment->update();
        }

    }

    public function  getCandidateTechnicalSkills($id, $user_id){
        return   User::where('identity', $id)->with(["artisansAssignedSkills", "SkillAssessmentAverage" => function($q) use($user_id) {
            $q->where('user_id', '=', $user_id); // '=' is optional
        }])->orderBy("created_at", "DESC")->get();
    }
    public function verifyPayment($transactionId)
    {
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
       return $res = json_decode($response);
    }

    public function makePayment($user,$request, $payment_method, $payment_gateway )
    {
        $invoice = Invoices::where("identity", $request->get("identity"))->firstOrFail();
        $status = $invoice->status;
        \Illuminate\Support\Facades\Log::info("info", ["msg" => $invoice]);

        if ($invoice->percentage == 100){
            if (Invoices::where("id", $invoice->id)->exists() && $invoice->status == 0){
                Invoices::class::where("id", $invoice->id)->update(["status" => 1]);
                $amount = Invoices::where("identity", $request->get("identity"))->value("amount_with_vat");
                return $payment =  $this->makeTransferPayment($invoice->job_id, $user,$amount, $invoice->id, $request, $payment_method, $payment_gateway);
            }
        }else{
            if ($invoice->percentage == 75){
                if ($status <= 2){
                    if ($status == 0){
                        \Illuminate\Support\Facades\Log::info("info", ["msg" => "status is unpaid"]);
                        Invoices::class::where("id", $invoice->id)->update(["status" => 1]);
                        $amount = Invoices::where("identity", $request->get("identity"))->value("amount_with_vat");
                        return   $payment =  $this->makeTransferPayment($invoice->job_id, $user, $amount, $invoice->id, $request, $payment_method, $payment_gateway);
                    }else  if ($status == 2){
                        \Illuminate\Support\Facades\Log::info("info", ["msg" => "status is half payment"]);

                        Invoices::class::where("id", $invoice->id)->update(["status" => 3]);
                        $amount = Invoices::where("identity", $request->get("identity"))->value("bal_with_vat");
                        return   $payment = $this->makeTransferPayment($invoice->job_id, $user,$amount, $invoice->id, $request, $payment_method, $payment_gateway);
                    }else{
                        return false;
                    }

                }
            }
        }

        \Illuminate\Support\Facades\Log::info("info", ["msg" => "There is an issue"]);


    }
    public function makeTransferPayment($job_id, $user, $amount, $invoice_Id, $request, $payment_method, $payment_gateway)
    {
        \Illuminate\Support\Facades\Log::info("info", ["msg" => "Reaching payment $job_id"]);

        try {
            $payment = new ClientBankTransfers();
            $payment->payment_method = $payment_method;
            $payment->bank = $request->get("bank") ?? null;
            $payment->depositor_name = $user->full_name;
            $payment->amount = $amount;
            $payment->payment_gateway = $payment_gateway;
            $payment->purchase_date = \Carbon\Carbon::today();
            $payment->phone = $user->phone;
            $payment->email = $user->email;
            $payment->user_id = $user->id;
            $payment->invoice_id = $invoice_Id;
            $payment->transaction_id = CommonHelpers::generateCramp("user");
            $payment->trx_id = \Illuminate\Support\Str::random(20);
            $payment->save();

            \Illuminate\Support\Facades\Log::info("info", ["msg" => "Payment id is " . $payment->id]);
            EmployerJobs::where("id", $job_id)->update(["payment_id" => $payment->id]);
            return $payment;
        }catch (\Exception $exception){
            \Illuminate\Support\Facades\Log::info("Error", ["error" =>  $exception->getMessage()]);

        }
    }
    public function generateInvoiceNumber($count, $length = 6)
    {
        $uniqueNumbers = [];

        while (count($uniqueNumbers) < $count) {
            // Generate a random number with a specified length (e.g., 6 digits)
            $randomNumber = str_pad(mt_rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);

            // Ensure the number is unique before adding it
            if (!in_array($randomNumber, $uniqueNumbers)) {
                $uniqueNumbers[] = $randomNumber;
            }
        }

        return $uniqueNumbers[0];
    }
    public function addPaymentAndInvoice($request, $status, $package, $utils, $jobs,  $percentage, $amount, $vat, $total, $balance)
    {

        $amountWithVat = ($amount * Constants::$VAT) + $amount;
        $balWithVat = ($balance * Constants::$VAT) + $balance;


        $identity =  CommonHelpers::generateCramp("user");
        $invoice_number = $utils->generateInvoiceNumber(6);

        try {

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

            return $invoice;
        }catch (\Exception $exception){
            return  $utils->message("error", $exception->getMessage() , 200);

        }
    }

    public function deleteFileForMobile($data)
    {
        if (Storage::disk('public')->exists($data->id_cards)) {
            Storage::disk('public')->delete($data->id_cards);
            return true;
        }else{
            return false;
        }
    }
    public function deleteFile($fileName)
    {
        // File in storage/app/public directory
        $filePath = 'storage/' . $fileName;

        if (Storage::exists($filePath)) {
            Storage::delete($filePath);
            return true;
        }

        return false;
    }
    public function getUserId($request): int
    {
        return $request->id;
    }
    public function generateIdentity()
    {

        $mt = explode(' ', microtime());
        $rand = time() . rand(10, 99);
        $time = ((int)$mt[1]) * 1000000 + ((int)round($mt[0] * 1000000));
        return $generated = $rand . $time;
    }
    public function message($msg = "Success", $data, $code): JsonResponse
    {
        return response()->json(["msg" => $msg, "data" => $data], $code);
    }


    public function validateFileSize($fileSize): bool
    {
        if (!empty($fileSize)){
            if ($fileSize > 20097152) {
                return false;
            }
            return true;
        }
        return false;
    }

    public function uploadFile($fileName, $file, $folder)
    {
        $filePath =  $file->storeAs(
            $folder,
            $fileName,
            "public"
        );
        return [
            "filePath" =>  $filePath
        ];
    }
    public function validateImageExtension($ext): bool
    {
        if (!empty($ext)){
            $allowed = array('gif', 'png', 'jpg','jpeg');
            if (!in_array($ext, $allowed)) {
                return false;
            }
            return true;
        }
        return false;

    }
    public function validateFileExtension($ext): bool
    {
        if (!empty($ext)) {
            $allowed = array('pdf');
            if (!in_array($ext, $allowed)) {
                return false;
            }
            return true;
        }
        return false;

    }
    public function convertBase64ToImage($request, $image, $path): array
    {
        preg_match("/data:image\/(.*?);/",$image,$image_extension); // extract the image extension
        $image = preg_replace('/data:image\/(.*?);base64,/','',$image); // remove the type part
        $image = str_replace(' ', '+', $image);
        $imageName = $path.'/image_' . time() . '.' . $image_extension[1]; //generating unique file name;
        return [
            "image" =>  $image,
            "imageName" => $imageName
        ];
    }

    public function sendNotification(Request $request)
    {

        $firebaseToken = "dQJlHc_dbfVBHz3zJDZrla:APA91bGQWALdrSeKvY6HRQ1Z1mfT1LpcwkwHsLfUMwxPwBtB7UL4ac7QP_HEJimG6msOLvJLCywBIG7dHY4CGgprutSd_qe_H";

        $SERVER_API_KEY = env("FIREBASE_SERVER_KEY");

        $data = [
            "registration_ids" => $firebaseToken,
            "notification" => [
                "title" => $request->get("title"),
                "body" => $request->get("body"),
                "content_available" => true,
                "priority" => "high",
            ]
        ];
        $dataString = json_encode($data);

        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);

        $response = curl_exec($ch);

        dd($response);
    }
}
