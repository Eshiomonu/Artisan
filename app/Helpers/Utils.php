<?php
namespace App\Helpers;
use LiteSpeed\REST;
use App\Models\User;
use App\Models\Invoices;
use App\Models\WorkPhotos;
use Illuminate\Support\Str;
use App\Models\ArtisanSkill;
use App\Models\EmployerJobs;
use PhpParser\Node\Expr\Array_;
use \Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Models\ClientBankTransfers;
use Illuminate\Support\Facades\Auth;
use App\Models\SkillAssessmentAverage;
use Illuminate\Support\Facades\Storage;
use App\Models\SkillAssessmentForArtisan;

class Utils{


    public function uploadWorkPhotos($workPhotos, $id)
    {

        foreach ($workPhotos as $key => $workPhoto) {

            $fileName = $workPhoto->getClientOriginalName();

            $utils = new \App\Utils\Utils();
            $milliseconds = round(microtime(true) * 1000);
            $imageName = 'image_' . $milliseconds . '.' . $workPhoto->extension();;
             $workPhotoPath = $utils->UploadFile($imageName, $workPhoto, "work_photos");
            $workPhotos = new WorkPhotos();
            $workPhotos->name = substr($fileName, 0, -3);
            $workPhotos->photos = $workPhotoPath["filePath"];
            $workPhotos->identity = CommonHelpers::generateCramp("user");
            $workPhotos->user_id = $id;
            $workPhotos->save();
        }

    }
    public function getJobForUser($user_id)
    {

       return $jobs = DB::table('job_mergings')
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
                "job_mergings.user_id",
                "job_mergings.id as job_merging_id",
                "job_mergings.approved",
                "job_mergings.approved",
                "recruiters.url",
                "recruiters.name",
                "users.full_name",
                "employer_jobs.recruiter_id"
            ]);
    }


    public function makePayment($request, $payment_method, $payment_gateway, $amount )
    {
        $invoice = Invoices::where("identity", $request->get("identity"))->firstOrFail();
        $status = $invoice->status;

        if ($invoice->percentage == 100){
            if (Invoices::where("id", $invoice->id)->exists() && $invoice->status == 0){
                Invoices::where("id", $invoice->id)->update(["status" => 3]);
                return $this->makeTransferPayment($amount, $invoice->id, $request, $payment_method, $payment_gateway);
            }
        }else{
            if ($invoice->percentage == 75){
                if ($status <= 2){
                    if ($status == 0){
                        Invoices::where("id", $invoice->id)->update(["status" => 1]);
                        return $this->makeTransferPayment($amount, $invoice->id, $request, $payment_method, $payment_gateway);
                    }else  if ($status == 2){
                        Invoices::where("id", $invoice->id)->update(["status" => 3]);
                        return $this->makeTransferPayment($amount, $invoice->id, $request, $payment_method, $payment_gateway);
                    }

                }
            }
        }

    }
    public function makeTransferPayment($amount, $invoice_Id, $request, $payment_method, $payment_gateway)
    {

        $payment = new ClientBankTransfers();
        $payment->payment_method = $payment_method;
        $payment->bank = $request->get("bank") ?? null;
        $payment->depositor_name = Auth::user()->full_name;
        $payment->amount = $amount;
        $payment->payment_gateway = $payment_gateway;
        $payment->purchase_date = \Carbon\Carbon::today();
        $payment->phone = Auth::user()->phone;
        $payment->email = Auth::user()->email;
        $payment->user_id = Auth::user()->id;
        $payment->invoice_id = $invoice_Id;
        $payment->transaction_id = CommonHelpers::generateCramp("user");
        $payment->trx_id = \Illuminate\Support\Str::random(20);
        $payment->save();
        return $payment->id;
    }

    public function generateUniqueCode($length = 10) {
        // Ensure that the length is even, as `bin2hex` doubles the size
        $bytes = ceil($length / 2);

        // Generate random bytes and convert them to a hexadecimal string
        $randomString = bin2hex(random_bytes($bytes));

        // Return the string truncated to the desired length
        return substr($randomString, 0, $length);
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
    public function searchJobByCategory($category)
    {

       return $job_by_category = EmployerJobs::orderBy("created_at", "ASC")->where("business_category_id", $category)
            ->paginate(20)
            ->appends(request()->query());
    }
    public function searchJobByCategoryAndSkill($category, $skills)
    {
       return $job_by_category = EmployerJobs::leftJoin("job_assigned_skills", "employer_jobs.id", "=", "job_assigned_skills.job_id")
            ->where("job_assigned_skills.skills", 'like', '%'. $skills .'%')
            ->orderBy("created_at", "ASC")->where("business_category_id", $category)
            ->paginate(20,$this->job_list_column())
            ->appends(request()->query());
    }
    public function searchJobByCategorySkillAndLocation($category, $skills, $location)
    {
        return $job_by_category = EmployerJobs::leftJoin("job_assigned_skills", "employer_jobs.id", "=", "job_assigned_skills.job_id")
            ->where("job_assigned_skills.skills", 'like', '%'. $skills .'%')
            ->where("employer_jobs.city", 'like', '%'. $location .'%')
            ->orderBy("created_at", "ASC")->where("business_category_id", $category)
            ->paginate(20,$this->job_list_column())
            ->appends(request()->query());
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
    public function artisanSkills($id)
    {
        return ArtisanSkill::where("category_id", $id)->get();
    }
    public function getEmployer($role, $search_item)
    {
        return User::leftJoin("agent_candidates", "agent_candidates.candidate_id", "=", "users.id")
                ->where('users.role', '=', $role)
                ->where(function ($q) use ($search_item) {
                    $q->where('users.full_name', 'like', '%' .$search_item . '%')
                        ->orWhere('users.email', 'like', '%' . $search_item . '%')
                        ->orWhere('users.phone', 'like', '%' . $search_item . '%')
                        ->orWhere('users.street_address', 'like', '%' . $search_item . '%')
                        ->orWhere('users.city', 'like', '%' . $search_item . '%');
                })
                ->distinct()
                ->orderBy("id", "DESC")
                ->paginate(20, $this->userColumns())
                ->appends(request()->query());
    }


    public function getArtisanByLocationAndSkillAndSearchItem($skill, $role, $location, $search_item)
    {
       return User::join("categories", "users.business_category", "=", "categories.id")
            ->join("artisans_assigned_skills", "artisans_assigned_skills.user_id", "=", "users.id")
            ->join("job_mergings", "job_mergings.user_id", "=", "users.id")
            ->leftJoin("agent_candidates", "agent_candidates.candidate_id", "=", "users.id")
            ->where('users.role', '=', $role)
            ->where(function ($q) use ($location, $skill, $search_item) {
                $q->where('users.Role', '=', 'Artisan')
                    ->where('artisans_assigned_skills.skills', $skill)
                    ->where('artisans_assigned_skills.skills', 'like', '%' . $skill . '%')
                    ->orWhere('categories.name', 'like', '%' . $search_item . '%')
                    ->orWhere('users.email', 'like', '%' . $search_item . '%')
                    ->orWhere('users.phone', 'like', '%' . $search_item . '%')
                    ->orWhere('users.street_address', 'like', '%' . $search_item . '%');
            })
            ->distinct()
            ->orderBy("id", "DESC")
            ->paginate(20, $this->userColumns())
            ->appends(request()->query());
    }
    public function getArtisanByLocation($role, $location)
    {
       return User::join("categories", "users.business_category", "=", "categories.id")
            ->join("artisans_assigned_skills", "artisans_assigned_skills.user_id", "=", "users.id")
            ->join("job_mergings", "job_mergings.user_id", "=", "users.id")
            ->join("agent_candidates", "agent_candidates.candidate_id", "=", "users.id")
            ->where('users.role', '=', $role)
            ->where(function ($q) use ($location) {
                $q->where('users.Role', '=', 'Artisan')
                    ->where('users.city', 'like', '%' . $location . '%');
            })
            ->distinct()
            ->orderBy("id", "DESC")
            ->paginate(20, $this->userColumns())
            ->appends(request()->query());
    }
    public function getArtisan($skill, $role, $search_item)
    {
       return User::join("categories", "users.business_category", "=", "categories.id")
            ->leftJoin("artisans_assigned_skills", "artisans_assigned_skills.user_id", "=", "users.id")
            ->leftJoin("job_mergings", "job_mergings.user_id", "=", "users.id")
            ->leftJoin("agent_candidates", "agent_candidates.candidate_id", "=", "users.id")
            ->where('users.role', '=', $role)
            ->where(function ($q) use ($search_item, $skill) {
                $q->where('users.full_name', 'like', '%' .$search_item . '%')
                    ->where('users.Role', '=', 'Artisan')
                    ->where('artisans_assigned_skills.skills', 'like', '%' . $skill . '%')
                    ->orWhere('categories.name', 'like', '%' . $search_item . '%')
                    ->orWhere('users.email', 'like', '%' . $search_item . '%')
                    ->orWhere('users.phone', 'like', '%' . $search_item . '%')
                    ->orWhere('users.street_address', 'like', '%' . $search_item . '%');
            })
            ->distinct()
            ->orderBy("id", "DESC")
            ->paginate(20, $this->userColumns())
            ->appends(request()->query());
    }
    public function getAllArtisans($request, $search_item = "", $referral = 0)
    {
        if ($referral == 0)
           return $users = User::leftJoin("job_mergings", "job_mergings.user_id", "=", "users.id")
                ->where(function ($q) {
                    $q->where('users.role', '=', "Artisan");
                })
                ->leftJoin("agent_candidates", "agent_candidates.candidate_id", "=", "users.id")
                ->distinct()
                ->orderBy("id", "DESC")
                ->limit(20)
                ->paginate(20,$this->userColumns())
                ->appends(request()->query());
        else
            return $users = User::leftJoin("job_mergings", "job_mergings.user_id", "=", "users.id")
                ->where(function ($q) {
                    $q->where('users.role', '=', "Artisan");
                    $q->where('users.referred_by_link', 1);
                })
                ->leftJoin("agent_candidates", "agent_candidates.candidate_id", "=", "users.id")
                ->distinct()
                ->orderBy("id", "DESC")
                ->paginate(20,$this->userColumns())
                ->appends(request()->query());

    }
    public function searchArtisansWithLocationAndCategory($location, $skill)
    {

        return $users = User::leftJoin("artisans_assigned_skills", "artisans_assigned_skills.user_id", "=", "users.id")
            ->leftJoin("agent_candidates", "agent_candidates.candidate_id", "=", "users.id")
            ->where('users.role', '=', "Artisan")
            ->where('artisans_assigned_skills.skills', 'like', '%' . $skill . '%')
            ->where('users.city', 'like', '%' . $location . '%')
            ->distinct()
            ->orderBy("id", "DESC")
            ->paginate(20, $this->userColumns())
            ->appends(request()->query());
    }
    public function searchArtisansWithLocationAndItem($search_item, $location)
    {
       return $users = User::leftJoin("artisans_assigned_skills", "artisans_assigned_skills.user_id", "=", "users.id")
            ->leftJoin("job_mergings", "job_mergings.user_id", "=", "users.id")
            ->leftJoin("agent_candidates", "agent_candidates.candidate_id", "=", "users.id")
            ->where('users.role', '=', "Artisan")
            ->where(function ($q) use ($location, $search_item) {
                $q->where('users.Role', '=', 'Artisan')
                ->where('users.city', 'like', '%' . $location . '%')
                ->where('users.full_name', 'like', '%' . $search_item . '%');
            })
            ->distinct()
            ->orderBy("id", "DESC")
            ->paginate(20, $this->userColumns())
            ->appends(request()->query());
    }

    public function searchArtisansWithOnlyCategory($request, $skill)
    {
       return $users = User::leftJoin("artisans_assigned_skills", "artisans_assigned_skills.user_id", "=", "users.id")
            ->leftJoin("job_mergings", "job_mergings.user_id", "=", "users.id")
            ->leftJoin("agent_candidates", "agent_candidates.candidate_id", "=", "users.id")
            ->where('users.role', '=', "Artisan")
            ->where(function ($q) use ($request, $skill) {
                $q->where('users.Role', '=', 'Artisan')
                ->where('artisans_assigned_skills.skills', 'like', '%' . $skill . '%');
            })
            ->distinct()
            ->orderBy("id", "DESC")
            ->paginate(20, $this->userColumns())
            ->appends(request()->query());
    }

    public function userColumns()
    {
        return [
            "users.id",
            "users.full_name",
            "users.email",
            "users.date_of_birth",
            "users.business_category",
            "users.status",
            "users.phone",
            "users.availability",
            "users.created_at",
            "users.block",
            "users.identity",
            "users.guarantor_address",
            "users.guarantor_email",
            "users.guarantor_phone",
            "users.guarantor_name",
            "users.city",
            "users.role",
            "users.featured",
            "users.archive",
            "users.scheduled_for_interview",
            "users.employability",
            "users.soft_skill",
            "agent_candidates.agent_id",
            "users.whatsapp_number"
        ];
    }
    public function searchArtisans($request, $search_item)
    {

        return $users = User::leftJoin("agent_candidates", "agent_candidates.candidate_id", "=", "users.id")
            ->where('role', '=', "Artisan")
            ->where(function ($q) use ($request, $search_item) {
                $q->where('full_name', 'like', '%' .$search_item . '%')
                    ->orWhere('email', 'like', '%' . $search_item . '%')
                    ->orWhere('phone', 'like', '%' . $search_item . '%')
                    ->orWhere('street_address', 'like', '%' . $search_item . '%')
                    ->orWhere('city', 'like', '%' . $search_item . '%');
            })
            ->distinct()
            ->orderBy("id", "DESC")
            ->paginate(20, $this->userColumns());
    }
    public function generateIdentity()
    {
        $milliseconds = floor(microtime(true) * 1000);
        $identity = "art_job_" . $milliseconds . \Illuminate\Support\Str::random(20);
        if (empty($identity))
            $this->generateIdentity();
        return $identity;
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

                $skillAssessment =  SkillAssessmentAverage::where("user_id", $user_id)->where("skill_id",  $skills[$key])->firstOrFail();
                $skillAssessment->total = $total;
                $skillAssessment->average = $average;
                $skillAssessment->no_of_employers = $no_of_employer;
                $skillAssessment->update();
            }

    }

    public function  getCandidateTechnicalSkills($id, $skill_type, $user_id){
        return   User::where('identity', $id)->with(["workPhotos", "artisansAssignedSkills", "SkillAssessmentAverage" => function($q) use($user_id) {
            $q->where('user_id', '=', $user_id); // '=' is optional
        }])->orderBy("created_at", "DESC")->get();
    }
    public function UploadFile(UploadedFile $file, $folder = null, $disk = 'public', $filename = null)
    {
        $file_extension = $file->extension();
        $file_size = $file->getSize();
        $current_date = date('Y_m_d');;
        $fileName = Str::random(20);
        $fileName = $fileName.'_'.$current_date . '.' . $file_extension;
        $extensions = ["jpg","jpeg","png","gif","doc","docx", "pdf"];

        if (!in_array($file_extension, $extensions))
            return "File type must be PDF or Word";

        $filePath =  $file->storeAs(
            $folder,
            $fileName,
            $disk
        );
        return [
            "filePath" =>  $filePath
        ];
    }

    public function deleteFile($path, $disk = 'public'): bool
    {
        if(Storage::disk($disk)->delete($path)){
            return  true;
        }else{
            return false;
        }
    }
}
