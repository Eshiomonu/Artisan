<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Mobile\CandidateController;
use App\Http\Controllers\Mobile\ChatConroller;
use App\Http\Requests\StoreChatRequest;
use App\Http\Resources\Candidate;
use App\Mail\ClientJobMerging;
use App\Models\HireMe;
use App\Models\Mobile\Chat;
use App\Models\Trainings;
use Throwable;
use Carbon\Carbon;
use App\Models\User;
use App\Helpers\Utils;
use App\Models\Locals;
use App\Models\States;
use App\Models\Survey;
use App\Models\Category;
use App\Models\Invoices;
use App\Models\Location;
use App\Models\Payments;
use App\Models\Visitors;
use App\Models\ContactUs;
use App\Models\Countries;
use App\Models\Questions;
use App\Mail\ActivateMail;
use App\Models\AgentLinks;
use App\Models\Experience;
use App\Models\JobMerging;
use App\Models\NaijaStates;
use Illuminate\Support\Str;
use App\Events\MessageEvent;
use App\Mail\JobMergingMail;
use App\Mail\VerifyCodeMail;
use App\Models\ArtisanNotes;
use App\Models\ArtisanSkill;
use App\Models\BlockMessage;
use App\Models\ChatMessages;
use App\Models\EmployerJobs;
use App\Models\Subscription;
use Illuminate\Http\Request;
use mysql_xdevapi\Exception;
use App\Models\Subscriptions;
use Illuminate\Routing\Route;
use App\Helpers\CommonHelpers;
use App\Models\ClientRequests;
use App\Models\CustomerRating;
use App\Mail\VerificationEmail;
use App\Models\AgentCandidates;
use App\Models\ArtisanServices;
use App\Models\JobApplications;
use App\Mail\BlockCandidateMail;
use App\Models\BusinessCategory;
use App\Models\ClientNewRequest;
use App\Mail\WelcomeToArtisanOga;
use App\Mail\RejectJobApplication;
use Illuminate\Support\Facades\DB;
use WPForms\Vendor\Stripe\Invoice;
use App\Models\ClientBankTransfers;
use Illuminate\Contracts\Queue\Job;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Models\ArtisanAssignedSkills;
use App\Models\AwardsAndCertificates;
use Illuminate\Http\RedirectResponse;
use App\Mail\ClientAccountDetailsMail;
use App\Models\ArtisansAssignedSkills;
use App\Models\ArtisansAssignmentLogs;
use App\Models\SkillAssessmentAverage;
use App\Models\SkillAssessmentMerging;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Mail\NotifyPartnerAccountStatus;
use App\Models\SkillAssessmentsMergings;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Mobile\Controller;
use App\Mail\AssignedNewClientNotification;
use Illuminate\Testing\Fluent\Concerns\Has;
use App\Mail\AssignedNewCandidateNotification;

class AdminController extends Controller
{

    public function scheduleForTraining(Request $request)
    {
        $request->validate([
            "identity" => "required",
        ]);

        $identity =  $request->get("identity");
        if (!empty($identity)) {
            $user = User::where("identity", $identity)->first();
            $user->scheduled_for_interview = 1;
            $user->update();
        }

        return \redirect()->back()->with("response", "Training Scheduled for Employability Training Successfully");

    }
    public function candidateJobStatus(Request $request)
    {
        $title = "Artisan Management";

        $identity = $request->get('identity');
        $status = $request->get('status');

        $agent_id = User::where("identity", $identity)->first()->id;

         $candidates = AgentCandidates::leftJoin("job_mergings", "agent_candidates.candidate_id", "=", "job_mergings.user_id")
                        ->where("job_mergings.approved", 5)
                        ->distinct("job_mergings.identity")
                        ->get();
        $db_skills = ArtisanSkill::all();
        return view("admin.agent_candidate", compact('title', 'candidates', 'db_skills'));

    }
    public function updateJobCandidateStatus(Request $request, \App\Utils\Utils $utils)
    {
        $request->validate([
            "jobMergingId" => "required",
            "selectedValue" => "required",
        ]);

        $jobMergingId = $request->get('jobMergingId');
        $selected_value  = $request->get('selectedValue');
        $status = "";

        if($selected_value == 0)
            $status = "Applied";
        elseif($selected_value == 1)
            $status = "Screened";
        elseif($selected_value == 2)
            $status = "Rejected";
        elseif($selected_value == 4)
            $status = "Interviewed";
        elseif($selected_value == 5)
            $status = "Accepted";
        else
            $status = "No Show";

        if(JobMerging::where("identity", $jobMergingId)->value("approved") != 5){
            try {
                DB::transaction(function () use ($jobMergingId, $selected_value, $utils, $status) {
                    JobMerging::where("identity", $jobMergingId)->update(["status_changed" => 1, "approved" => $selected_value]);
                    if (JobMerging::where("identity", $jobMergingId)->exists()){
                        $job_merging = JobMerging::where("identity", $jobMergingId)->firstOrFail();
                        $user_id = $job_merging->user_id;
                    }
                    else{
                        $artisanAssessmentLogs = ArtisansAssignmentLogs::where("identity", $jobMergingId)->firstOrFail();
                        $user_id = $artisanAssessmentLogs->artisan_id;
                    }

                    $utils->candidateAssessmentLog($user_id, $job_merging->job_id, $job_merging->employer_id, $job_merging->id, $selected_value);
                    return true;
                });
            } catch (Throwable $e) {
                return response()->json([
                    "msg" => $e->getMessage()
                ]);
            }
        }


        return response()->json([
            "msg" => "success",
            "status" => $status
        ]);

    }
    public function allCandidates(Request $request, Utils $utils)
    {

        if ($request->ajax()) {
            $start_date = $request->get("startDate");
            $end_date = $request->get("endDate");
            $search_item = $request->get("search_item");
            $fieldRecruiter = $request->get("fieldRecruiter");
            $job_status = $request->get("job_status");
            $field_recruiter_id = User::where("identity", $fieldRecruiter)->first()->id;

            if(!empty($search_item)){

                $users = JobMerging::join('users', 'job_mergings.user_id', '=', 'users.id')
                    ->join("employer_jobs", "job_mergings.job_id", "=", "employer_jobs.id")
                    ->where(function ($query) use ($search_item) {
                        $query->where("users.full_name", "like", "%".$search_item."%");
                        $query->orWhere("users.email", "like", "%".$search_item."%");
                    })
                    ->orderBy("id", "DESC")
                    ->select(
                        'job_mergings.employer_id',
                        'job_mergings.job_id',
                        'job_mergings.approved',
                        'job_mergings.identity as merging_identity',
                        'users.email',
                        'job_mergings.updated_at',
                        'employer_jobs.industry',
                        'employer_jobs.recruiter_id',
                        'employer_jobs.job_title',
                        'users.id',
                        'users.full_name'
                    ) // Optional: select only what you need
                    ->paginate(20);

            }else if (!empty($job_status)){

                $users = JobMerging::join('users', 'job_mergings.user_id', '=', 'users.id')
                    ->join("employer_jobs", "job_mergings.job_id", "=", "employer_jobs.id")
                    ->where(function ($query) use ($job_status) {
                        $query->where("job_mergings.approved", "like", "%".$job_status."%");
                    })
                    ->orderBy("id", "DESC")
                    ->select(
                        'job_mergings.employer_id',
                        'job_mergings.job_id',
                        'job_mergings.approved',
                        'job_mergings.identity as merging_identity',
                        'users.email',
                        'job_mergings.updated_at',
                        'employer_jobs.industry',
                        'employer_jobs.recruiter_id',
                        'employer_jobs.job_title',
                        'users.id',
                        'users.full_name'
                    ) // Optional: select only what you need
                    ->paginate(20);

            }else if(!empty($job_status) && !empty($start_date) && !empty($end_date)){

                $users = JobMerging::join('users', 'job_mergings.user_id', '=', 'users.id')
                    ->join('employer_jobs', 'job_mergings.job_id', '=', 'employer_jobs.id')
                    ->where(function ($query) use ($job_status, $start_date, $end_date) {
                        $query->where('users.approved', $job_status);
                    })
                    ->orderBy("id", "DESC")
                    ->whereBetween('job_mergings.updated_at', [$start_date, $end_date]) // Replace with dynamic range if needed
                    ->select(
                        'job_mergings.employer_id',
                        'job_mergings.job_id',
                        'job_mergings.approved',
                        'job_mergings.identity as merging_identity',
                        'users.email',
                        'job_mergings.updated_at',
                        'employer_jobs.industry',
                        'employer_jobs.recruiter_id',
                        'employer_jobs.job_title',
                        'users.id',
                        'users.full_name'
                    )
                    ->paginate(20);


            }
            $totalApproved = AgentCandidates::join('job_mergings', 'agent_candidates.candidate_id', '=', 'job_mergings.user_id')
                ->where('agent_candidates.agent_id', $field_recruiter_id)
                ->where('job_mergings.approved', 2)
                ->count('job_mergings.id');

            return response()->json([
                "status" => "success",
                "html" => view('admin.sub_tables.candidate-mgt', compact("users"))->render(),
            ]);
        }else{

            $today = Carbon::today();
            $total_hired = ArtisansAssignmentLogs::where("approved", 5)->count();
            $total_applied = ArtisansAssignmentLogs::where("approved", 0)->count();
            $total_screened = ArtisansAssignmentLogs::where("approved", 1)->count();
            $total_interviewed = ArtisansAssignmentLogs::where("approved", 4)->count();
            $total_rejected = ArtisansAssignmentLogs::where("approved", 2)->count();
            $total_no_show = ArtisansAssignmentLogs::where("approved", 7)->count();

            $today_hired = ArtisansAssignmentLogs::where("approved", 5)->whereDate('updated_at', $today)->count();
            $today_applied = ArtisansAssignmentLogs::where("approved", 0)->whereDate('updated_at', $today)->count();
            $today_screened = ArtisansAssignmentLogs::where("approved", 1)->whereDate('updated_at', $today)->count();
            $today_interviewed = ArtisansAssignmentLogs::where("approved", 4)->whereDate('updated_at', $today)->count();
            $today_rejected = ArtisansAssignmentLogs::where("approved", 2)->whereDate('updated_at', $today)->count();
            $today_no_show = ArtisansAssignmentLogs::where("approved", 7)->whereDate('updated_at', $today)->count();

            $users = JobMerging::join('users', 'job_mergings.user_id', '=', 'users.id')
                ->join("employer_jobs", "job_mergings.job_id", "=", "employer_jobs.id")
                ->orderBy("id", "DESC")
                ->select(
                    'job_mergings.employer_id',
                    'job_mergings.employer_id',
                    'job_mergings.user_id',
                    'job_mergings.approved',
                    'job_mergings.updated_at',
                    'job_mergings.identity as merging_identity',
                    'users.email',
                    'employer_jobs.industry',
                    'employer_jobs.recruiter_id',
                    'employer_jobs.job_title',
                    'employer_jobs.industry',
                    'users.id',
                    'users.full_name'
                ) // Optional: select only what you need
                ->paginate(20);

            return view("admin.screened_for_fr", compact(
                'total_hired',
                'total_applied',
                'total_screened',
                'total_interviewed',
                'total_rejected',
                'total_no_show',
                'today_applied',
                'today_hired',
                'today_interviewed',
                'today_rejected',
                'today_no_show',
                'today_screened',
                'users'
            ));
        }
    }

    public function candidateSearch(Request $request, \App\Utils\Utils $utils) {
            if ($request->ajax()) {

                 $fieldRecruiter = $request->get("fieldRecruiter") ?? "";
                $start_date = $request->get("startDate");
                $end_date = $request->get("endDate");
                $search_item = $request->get("search_item");
                $role = $request->get("role");
                $job_status = $request->get("job_status");
                $field_recruiter_id = "";
                if ($fieldRecruiter != "")
                    $field_recruiter_id = User::where("identity", $fieldRecruiter)->first()->id;

                if(!empty($search_item)){
                    $users = JobMerging::join('users', 'job_mergings.user_id', '=', 'users.id')
                        ->join("employer_jobs", "job_mergings.job_id", "=", "employer_jobs.id")
                        ->join("agent_candidates", "users.id", "=", "agent_candidates.candidate_id")
                        ->where(function ($query) use ($search_item) {
                            $query->where("users.full_name", "like", "%".$search_item."%");
                            $query->orWhere("users.email", "like", "%".$search_item."%");
                        })
                        ->orderBy("job_mergings.id", "DESC")
                        ->select(
                            'job_mergings.employer_id',
                            'job_mergings.job_id',
                            'job_mergings.approved',
                            'job_mergings.user_id',
                            'employer_jobs.recruiter_id',
                            'agent_candidates.agent_id',
                            'job_mergings.identity as merging_identity',
                            'users.email',
                            'job_mergings.updated_at',
                            'employer_jobs.industry',
                            'employer_jobs.recruiter_id',
                            'employer_jobs.job_title',
                            'users.id',
                            'users.full_name'
                        ) // Optional: select only what you need
                        ->get();

                }else if (!empty($job_status) && !empty($field_recruiter_id) && !empty($start_date) && !empty($start_date != "00:00:00") && !empty($end_date) && !empty($end_date != "23:59:59") ){

                    $users = ArtisansAssignmentLogs::join('users', 'artisans_assignment_log.artisan_id', '=', 'users.id')
                                ->join("employer_jobs", "artisans_assignment_log.job_id", "=", "employer_jobs.id")
                                ->join("agent_candidates", "artisans_assignment_log.artisan_id", "=", "agent_candidates.candidate_id")
                                ->where(function ($query) use ($job_status, $field_recruiter_id, $start_date, $end_date) {
                                    $query->where("artisans_assignment_log.approved", $job_status);
                                    $query->where("agent_candidates.agent_id", $field_recruiter_id);
                                    $query->whereBetween('artisans_assignment_log.created_at', [$start_date, $end_date]);
                                })
                                ->orderBy("artisans_assignment_log.id", "DESC")
                                ->select(
                                    'artisans_assignment_log.employer_id',
                                    'artisans_assignment_log.job_id',
                                    'artisans_assignment_log.approved',
                                    'artisans_assignment_log.artisan_id',
                                    'artisans_assignment_log.created_at',
                                    'employer_jobs.recruiter_id',
                                    'agent_candidates.agent_id',
                                    'artisans_assignment_log.identity as merging_identity',
                                    'users.email',
                                    'artisans_assignment_log.updated_at',
                                    'employer_jobs.industry',
                                    'employer_jobs.recruiter_id',
                                    'employer_jobs.job_title',
                                    'users.id',
                                    'users.full_name'
                                )
                                ->distinct()
                                ->get();


                }else if (!empty($job_status) && !empty($start_date) && !empty($start_date != "00:00:00") && !empty($end_date) && !empty($end_date != "23:59:59") ){

                    $users = ArtisansAssignmentLogs::join('users', 'artisans_assignment_log.artisan_id', '=', 'users.id')
                        ->join("employer_jobs", "artisans_assignment_log.job_id", "=", "employer_jobs.id")
                        ->join("agent_candidates", "artisans_assignment_log.artisan_id", "=", "agent_candidates.candidate_id")
                        ->where(function ($query) use ($job_status, $field_recruiter_id, $start_date, $end_date) {
                            $query->where("artisans_assignment_log.approved", $job_status);
                            $query->whereBetween('artisans_assignment_log.updated_at', [$start_date, $end_date]); // Replace with dynamic range if needed

                        })
                        ->orderBy("artisans_assignment_log.id", "DESC")
                        ->select(
                            'artisans_assignment_log.employer_id',
                            'artisans_assignment_log.job_id',
                            'artisans_assignment_log.approved',
                            'artisans_assignment_log.artisan_id',
                            'agent_candidates.agent_id',
                            'artisans_assignment_log.identity as merging_identity',
                            'users.email',
                            'artisans_assignment_log.updated_at',
                            'employer_jobs.industry',
                            'employer_jobs.recruiter_id',
                            'employer_jobs.job_title',
                            'users.id',
                            'users.full_name'
                        ) // Optional: select only what you need
                        ->get();


                }else if (!empty($start_date) && !empty($start_date != "00:00:00") && !empty($end_date) && !empty($end_date != "23:59:59") ){

                    $users = ArtisansAssignmentLogs::join('users', 'artisans_assignment_log.artisan_id', '=', 'users.id')
                        ->join("employer_jobs", "artisans_assignment_log.job_id", "=", "employer_jobs.id")
                        ->join("agent_candidates", "artisans_assignment_log.artisan_id", "=", "agent_candidates.candidate_id")
                        ->where(function ($query) use ($job_status, $field_recruiter_id, $start_date, $end_date) {
                            $query->whereBetween('artisans_assignment_log.updated_at', [$start_date, $end_date]); // Replace with dynamic range if needed

                        })
                        ->orderBy("artisans_assignment_log.id", "DESC")
                        ->select(
                            'artisans_assignment_log.employer_id',
                            'artisans_assignment_log.job_id',
                            'artisans_assignment_log.approved',
                            'artisans_assignment_log.artisan_id',
                            'agent_candidates.agent_id',
                            'artisans_assignment_log.identity as merging_identity',
                            'users.email',
                            'artisans_assignment_log.updated_at',
                            'employer_jobs.industry',
                            'employer_jobs.recruiter_id',
                            'employer_jobs.job_title',
                            'users.id',
                            'users.full_name'
                        ) // Optional: select only what you need
                        ->get();


                }else if (!empty($job_status) && !empty($field_recruiter_id)){

                    $users = ArtisansAssignmentLogs::join('users', 'artisans_assignment_log.artisan_id', '=', 'users.id')
                        ->join("employer_jobs", "artisans_assignment_log.job_id", "=", "employer_jobs.id")
                        ->join("agent_candidates", "artisans_assignment_log.artisan_id", "=", "agent_candidates.candidate_id")
                        ->where(function ($query) use ($job_status, $field_recruiter_id) {
                            $query->where("artisans_assignment_log.approved", $job_status);
                            $query->where("agent_candidates.agent_id", $field_recruiter_id);// Replace with dynamic range if needed

                        })
                        ->orderBy("artisans_assignment_log.id", "DESC")
                        ->select(
                            'artisans_assignment_log.employer_id',
                            'artisans_assignment_log.job_id',
                            'artisans_assignment_log.approved',
                            'artisans_assignment_log.artisan_id',
                            'artisans_assignment_log.created_at',
                            'agent_candidates.agent_id',
                            'artisans_assignment_log.identity as merging_identity',
                            'users.email',
                            'artisans_assignment_log.updated_at',
                            'employer_jobs.industry',
                            'employer_jobs.recruiter_id',
                            'employer_jobs.job_title',
                            'users.id',
                            'users.full_name'
                        ) // Optional: select only what you need
                        ->get();

                }else {

                    $users = ArtisansAssignmentLogs::join('users', 'artisans_assignment_log.artisan_id', '=', 'users.id')
                        ->join("employer_jobs", "artisans_assignment_log.job_id", "=", "employer_jobs.id")
                        ->join("agent_candidates", "artisans_assignment_log.artisan_id", "=", "agent_candidates.candidate_id")
                        ->where(function ($query) use ($job_status, $field_recruiter_id) {
                            $query->where("agent_candidates.agent_id", $field_recruiter_id);// Replace with dynamic range if needed

                        })
                        ->orderBy("artisans_assignment_log.id", "DESC")
                        ->select(
                            'artisans_assignment_log.employer_id',
                            'artisans_assignment_log.job_id',
                            'artisans_assignment_log.approved',
                            'artisans_assignment_log.artisan_id',
                            'agent_candidates.agent_id',
                            'artisans_assignment_log.identity as merging_identity',
                            'users.email',
                            'artisans_assignment_log.updated_at',
                            'employer_jobs.industry',
                            'employer_jobs.recruiter_id',
                            'employer_jobs.job_title',
                            'users.id',
                            'users.full_name'
                        ) // Optional: select only what you need
                        ->get();

                }

                if(!empty($field_recruiter_id) && !empty($start_date) && $start_date != "00:00:00" && !empty($end_date) && $end_date != "23:59:59" ){
                    $total_hired = $utils->countFieldRecruiterStats($field_recruiter_id, 5, $start_date, $end_date);
                    $total_applied = $utils->countFieldRecruiterStats($field_recruiter_id, 0, $start_date, $end_date);
                    $total_screened = $utils->countFieldRecruiterStats($field_recruiter_id, 1, $start_date, $end_date);
                    $total_interviewed =  $utils->countFieldRecruiterStats($field_recruiter_id, 4, $start_date, $end_date);
                    $total_rejected =  $utils->countFieldRecruiterStats($field_recruiter_id, 2, $start_date, $end_date);
                    $total_no_show =  $utils->countFieldRecruiterStats($field_recruiter_id, 7, $start_date, $end_date);

                    $today_hired = $utils->countFieldRecruiterTodayStats($field_recruiter_id, 5);
                    $today_applied = $utils->countFieldRecruiterTodayStats($field_recruiter_id, 0);
                    $today_screened = $utils->countFieldRecruiterTodayStats($field_recruiter_id, 1);
                    $today_interviewed =  $utils->countFieldRecruiterTodayStats($field_recruiter_id, 4);
                    $today_rejected =  $utils->countFieldRecruiterTodayStats($field_recruiter_id, 2);
                    $today_no_show =  $utils->countFieldRecruiterTodayStats($field_recruiter_id, 7);

                }else if($field_recruiter_id ){
                    $total_hired = $utils->countFieldRecruiterStatsWithoutDate($field_recruiter_id, 5);
                    $total_applied = $utils->countFieldRecruiterStatsWithoutDate($field_recruiter_id, 0);
                    $total_screened = $utils->countFieldRecruiterStatsWithoutDate($field_recruiter_id, 1);
                    $total_interviewed =  $utils->countFieldRecruiterStatsWithoutDate($field_recruiter_id, 4);
                    $total_rejected =  $utils->countFieldRecruiterStatsWithoutDate($field_recruiter_id, 2);
                    $total_no_show =  $utils->countFieldRecruiterStatsWithoutDate($field_recruiter_id, 7);

                    $today_hired = $utils->countFieldRecruiterTodayStats($field_recruiter_id, 5);
                    $today_applied = $utils->countFieldRecruiterTodayStats($field_recruiter_id, 0);
                    $today_screened = $utils->countFieldRecruiterTodayStats($field_recruiter_id, 1);
                    $today_interviewed =  $utils->countFieldRecruiterTodayStats($field_recruiter_id, 4);
                    $today_rejected =  $utils->countFieldRecruiterTodayStats($field_recruiter_id, 2);
                    $today_no_show =  $utils->countFieldRecruiterTodayStats($field_recruiter_id, 7);

                }else{
                    $total_hired = $utils->countGeneralStats(5, $start_date, $end_date);
                    $total_applied = $utils->countGeneralStats(0, $start_date, $end_date);
                    $total_screened = $utils->countGeneralStats(1, $start_date, $end_date);
                    $total_interviewed =  $utils->countGeneralStats(4, $start_date, $end_date);
                    $total_rejected =  $utils->countGeneralStats(2, $start_date, $end_date);
                    $total_no_show =  $utils->countGeneralStats(7, $start_date, $end_date);

                    $today_hired = $utils->countTodayGeneralStats(5, $start_date, $end_date);
                    $today_applied = $utils->countTodayGeneralStats(0, $start_date, $end_date);
                    $today_screened = $utils->countTodayGeneralStats(1, $start_date, $end_date);
                    $today_interviewed =  $utils->countTodayGeneralStats(4, $start_date, $end_date);
                    $today_rejected =  $utils->countTodayGeneralStats(2, $start_date, $end_date);
                    $today_no_show =  $utils->countTodayGeneralStats(7, $start_date, $end_date);

                }


                $data = [
                    "today_hired" => $today_hired,
                    "today_applied" =>   $today_applied,
                    "today_screened" => $today_screened,
                    "today_interviewed" => $today_interviewed,
                    "today_rejected" => $today_rejected,
                    "today_no_show" => $today_no_show,
                    "total_hired" => $total_hired,
                    "total_applied" => $total_applied,
                    "total_screened" => $total_screened,
                    "total_interviewed" => $total_interviewed,
                    "total_rejected" => $total_rejected,
                    "total_no_show" => $total_no_show
                ];

                return response()->json([
                    "status" => "success",
                    "data" => $data,
                    "html" => view('admin.sub_tables.candidate_fr_mgt', compact("users"))->render(),
                    "number_html" => view('admin.sub_tables.stats', compact("data"))->render(),
                ]);

            }else{

                $today = Carbon::today();
                $total_hired = ArtisansAssignmentLogs::where("approved", 5)->count();
                $total_applied = ArtisansAssignmentLogs::where("approved", 0)->count();
                $total_screened = ArtisansAssignmentLogs::where("approved", 1)->count();
                $total_interviewed = ArtisansAssignmentLogs::where("approved", 4)->count();
                $total_rejected = ArtisansAssignmentLogs::where("approved", 2)->count();
                $total_no_show = ArtisansAssignmentLogs::where("approved", 7)->count();

                $today_hired = ArtisansAssignmentLogs::where("approved", 5)->whereDate('updated_at', $today)->count();
                $today_applied = ArtisansAssignmentLogs::where("approved", 0)->whereDate('updated_at', $today)->count();
                $today_screened = ArtisansAssignmentLogs::where("approved", 1)->whereDate('updated_at', $today)->count();
                $today_interviewed = ArtisansAssignmentLogs::where("approved", 4)->whereDate('updated_at', $today)->count();
                $today_rejected = ArtisansAssignmentLogs::where("approved", 2)->whereDate('updated_at', $today)->count();
                $today_no_show = ArtisansAssignmentLogs::where("approved", 7)->whereDate('updated_at', $today)->count();

                $users = JobMerging::join('users', 'job_mergings.user_id', '=', 'users.id')
                    ->join("employer_jobs", "job_mergings.job_id", "=", "employer_jobs.id")
                    ->join("agent_candidates", "job_mergings.user_id", "=", "agent_candidates.candidate_id")
                    ->orderBy("job_mergings.id", "DESC")
                    ->groupBy("job_mergings.user_id")
                    ->select(
                        'job_mergings.employer_id',
                        'job_mergings.job_id',
                        'job_mergings.approved',
                        'job_mergings.user_id',
                        'employer_jobs.recruiter_id', // keep only one
                        'agent_candidates.agent_id',
                        'job_mergings.identity as merging_identity',
                        'users.email',
                        'job_mergings.updated_at',
                        'employer_jobs.industry',
                        'employer_jobs.job_title',
                        'users.id',
                        'users.full_name'
                    )
                    ->get();


                $fieldRecruitersAll = AgentLinks::all(); // or whatever unique field you expect

                return view("admin.job_updates", compact(

                    "users",
                    'total_hired',
                    'total_applied',
                    'total_screened',
                    'total_interviewed',
                    'total_rejected',
                    'total_no_show',
                    'today_applied',
                    'today_hired',
                    'today_interviewed',
                    'today_rejected',
                    'today_no_show',
                    'fieldRecruitersAll',
                    'today_screened'
                ));

            }


    }


    public function archiveCandidate(Request $request)
    {
        $request->validate([
            "identity" => "required"
        ]);

        $user = User::where("identity", $request->get("identity"))->first();
        $user->archive = 1;
        $user->status = 0;
        $user->save();

        return redirect()->back()->with("response", "Candidate has been archived.");
    }

    public function unBlockAgent(Request $request)
    {

        $identity = $request->get("identity");

        User::where("identity", $identity)->update(["block" => 0]);

        return Redirect::back()->with("response", "Agent Account Unblocked Successfully.");
    }
    public function blockAgent(Request $request)
    {
        $identity = $request->get("identity");

        User::where("identity", $identity)->update(["block" => 1]);

        return Redirect::back()->with("response", "Agent Account Blocked Successfully.");
    }

    public function acceptAgent(Request $request)
    {
        $identity = $request->get("identity");

        User::where("identity", $identity)->update(["status" => 1]);
        $user_id =  User::where("identity", $identity)->value("id");
        $email =  User::where("identity", $identity)->value("email");

        $mailData = [
            "partnership" => AgentLinks::where("agent_id", $user_id)->value("partnership")
        ];
        Mail::to($email)->send(new NotifyPartnerAccountStatus($mailData));

        return Redirect::back()->with("response", "Agent Account Activated Successfully.");
    }
    public function agentJobs(Request $request)
    {
        $identity  = $request->get('identity');
        $employer_id = User::where("identity", $identity)->first()->id;
        $title = "Employers' Management";
        $jobs  = EmployerJobs::with(["invoices", "recruiters", "users"])->where("user_id", $employer_id)
            ->orderBy('created_at','DESC')
            ->paginate(20);
        return view('admin/employer-jobs', compact('title','jobs'));
    }
    public function agentCandidates(Request $request)
    {
        $title = "Artisan Management";

        $identity = $request->get('identity');

        $agent_id = User::where("identity", $identity)->first()->id;

        $candidates = AgentCandidates::with(["users"])->where('agent_id', $agent_id)->orderBy("created_at", "DESC")->get();
        $db_skills = ArtisanSkill::all();
        return view("admin.agent_candidate", compact('title', 'candidates', 'db_skills'));

    }



    public function agents(Request $request)
    {

        $validated = $request->validate([
            "startDate" => "sometimes",
            "endDate" => "sometimes",
            "search_item" => "sometimes",
        ]);
        if($request->ajax()) {

            $search_item = $request->get("search_item");
            $start_date = $request->get("startDate");
            $end_date =  $request->get("endDate");
            if(!empty($search_item)) {

                $agents = User::with(["agentIdentification", "agent_link", "agentCandidates"])
                            ->withCount([
                                "agentCandidates as agent_candidates_in_range_count" => function ($query) use ($search_item) {
                                      $query->where("full_name", "LIKE", "%{$search_item}%")
                                    ->orWhere("email", "LIKE", "%{$search_item}%");
                                },
                                "approvedJobSeekersJobs as approved_job_seekers_in_range_count" => function ($query) use ($search_item) {
                                      $query->where("full_name", "LIKE", "%{$search_item}%")
                                    ->orWhere("email", "LIKE", "%{$search_item}%");
                                },
                                "screenedJobSeekersJobs as screened_job_seekers_in_range_count" => function ($query) use ($search_item) {
                                      $query->where("full_name", "LIKE", "%{$search_item}%")
                                    ->orWhere("email", "LIKE", "%{$search_item}%");
                                },
                                "rejectedJobSeekersJobs as rejected_job_seekers_in_range_count" => function ($query) use ($search_item) {
                                      $query->where("full_name", "LIKE", "%{$search_item}%")
                                    ->orWhere("email", "LIKE", "%{$search_item}%");
                                },
                                "appliedJobSeekersJobs as applied_job_seekers_in_range_count" => function ($query) use ($search_item) {
                                      $query->where("full_name", "LIKE", "%{$search_item}%")
                                    ->orWhere("email", "LIKE", "%{$search_item}%");
                                },
                                "interviewedJobSeekersJobs as interviewed_job_seekers_in_range_count" => function ($query) use ($search_item) {
                                      $query->where("full_name", "LIKE", "%{$search_item}%")
                                    ->orWhere("email", "LIKE", "%{$search_item}%");
                                }
                            ])
                            ->where("role", "Agent")
                            ->where(function ($query) use ($search_item) {
                                $query->where("full_name", "LIKE", "%{$search_item}%")
                                    ->orWhere("email", "LIKE", "%{$search_item}%");
                            })
                            ->orderBy("id", "DESC")
                            ->get();

            }else if (!empty($start_date) && !empty($end_date)) {

                $agents =User::with([
                    "agentIdentification",
                    "agent_link",
                    // only load candidates within the date range
                    "agentCandidates" => function ($query) use ($start_date, $end_date) {
                        $query->whereBetween('created_at', [$start_date, $end_date]);
                    }
                ])
                    ->withCount([
                        "agentCandidates as agent_candidates_in_range_count" => function ($query) use ($start_date, $end_date) {
                            $query->whereBetween('created_at', [$start_date, $end_date]);
                        },
                    ])
                    ->where("role", "Agent")
                    ->whereHas('agentCandidates', function ($query) use ($start_date, $end_date) {
                        $query->whereBetween('created_at', [$start_date, $end_date]);
                    })
                    ->distinct()
                    ->orderBy("id", "DESC")
                    ->get();


            }else{

                $agents = User::with(["agentIdentification", "agent_link", "agentCandidates"])
                            ->withCount(
                                [
                                    "agentCandidates",
                                    "approvedJobSeekersJobs",
                                    "screenedJobSeekersJobs",
                                    "rejectedJobSeekersJobs",
                                    "appliedJobSeekersJobs"
                                ])
                            ->where("role", "Agent")
                            ->orderBy("id", "DESC")
                            ->get();
            }
            return response()->json([
                "status" => "success",
                "html" => view('admin.agent_body', compact("agents"))->render(),
            ]);
        }
       $agents = User::with(["agentIdentification", "agent_link", "agentCandidates"])
           ->withCount(
               [
                   "agentCandidates",
                   "approvedJobSeekersJobs",
                   "screenedJobSeekersJobs",
                   "rejectedJobSeekersJobs",
                   "appliedJobSeekersJobs"
               ])
           ->where("role", "Agent")
           ->orderBy("id", "DESC")
           ->get();

        return view("admin.agents", compact("agents"));
    }


    public function uploadCertificate(Request $request)
    {

        return view("admin.upload-certificate")->with("identity", $request->get("identity"));
    }

    public function saveCertificate(Request $request, Utils $utils)
    {
        $request->validate([
            'certificate' => 'required|mimes:jpg,jpeg,png|max:2048', // 2MB max
            'identity' => "required",
            'type' => "required",
        ]);

        if($request->hasFile('certificate')){
            $utils = new Utils();
            $certificate = $utils->UploadFile($request->file("certificate"), "certificates");
            $identity =  $request->get("identity");

            $user = User::where("identity", $identity)->firstOrFail();
            $user->certificate  = $certificate['filePath'];
            $type = $request->get("type");

            $award = new AwardsAndCertificates();
            $award->type =  $type;
            $award->user_id =  $user->id;
            $award->certificate =  $certificate['filePath'];
            $award->save();

            if ($type == "employability"){
                $user = User::find($user->id);
                $user->employability = 1;
                $user->update();
            }else{

                $user = User::find($user->id);
                $user->soft_skill = 1;
                $user->update();
            }

        }

        return Redirect::back()->with("response", "Certificate Uploaded Successfully");
    }
    public function savePayments(Request $request)
    {

        $payment = ClientBankTransfers::where("id", $request->get("id"))->update(
            [
                "amount" => $request->get("initial_deposit"),
                "balance" => $request->get("balance")
            ]
        );
        return Redirect::back()->with("response", "Payment Updated Successfully.");


    }

    public function confirmNewPayment()
    {

    }
    public function confirmPayment(Request $request)
    {
        $status = $request->get("status") + 1;
        $identity =  $request->get("identity");
        $id = Invoices::where("identity", $identity)->value("id");
        Payments::where("invoice_id", $id)->update(["status" => $status]);
        $payment = Invoices::where("identity", $identity)->update(["status" => $status]);
        return Redirect::back()->with("response", "Payment Confirmed Successfully.");
    }
    public function saveNote(Request $request)
    {
        $request->validate([
            "user_id" => "required",
            "note" => "required",
        ]);
        $notes = new ArtisanNotes();
        $notes->user_id = $request->get("user_id");
        $notes->notes = $request->get("note");
        $notes->recruiter_id = Auth::user()->id;
        $notes->save();
        return Redirect::back()->with('success', 'Note has been saved.');
    }
    public function addNote(Request $request)
    {
        $identity = $request->get("identity");
        $name = User::where("identity", $identity)->first()->full_name;
        $user_id = User::where("identity", $identity)->first()->id;
        $notes = ArtisanNotes::with("users")->where("user_id", $user_id)->get();
        return view("admin.add-note", compact("identity", "name", "user_id", "notes"));

    }
    public function getCandidatesByReferral(Request $request, Utils $utils)
    {

        Session::forget('employer');
        $title = "Artisan Management";
        $users = [];
//        return User::join("categories", "users.business_category", "=", "categories.id")->Where('categories.name', 'like', '%' . $request->get("search_item") . '%')->get();

        $search_item = $request->get("search_item");
        $skill = $request->get("category");
        $location = $request->get("location");
        $db_skills = ArtisanSkill::orderBy("name", "ASC")->get();
        if($request->ajax()) {
            $users = "";
            $role = $request->get("role");
            if (!empty($role) && $role == "artisan") {
                if (!empty($location) && !empty($skill)){
                    $users = $utils->getArtisanByLocationAndSkill($skill, $role, $location);
                }else if (!empty($search_item) && !empty($skill)){
                    $users = $utils->getArtisan($skill, $role, $search_item);
                }else if (!empty($search_item) && !empty($skill)){
                    $users = $utils->searchArtisansWithLocationAndCategory($location, $skill);
                }elseif (empty($search_item) && !empty($skill)){
                    $users = $utils->searchArtisansWithOnlyCategory($request, $skill);
                }else if (!empty($location)){
                    $users = $utils->getArtisanByLocation($role, $location);
                }else if (!empty($search_item)){
                    $users =  $utils->searchArtisans($request, $search_item);
                }else{
                    $users =  $utils->getAllArtisans($request, $search_item);
                }
            }else if($role == "employer"){
                $users = $utils->getEmployer($role, $search_item, 1);
            }
            return view('admin.sub_tables.artisan-mgt', compact('title', 'users'))->render();
        }else{
            $users =  $utils->getAllArtisans($request, $search_item, 1);
            return view('admin/user-mgt', compact('title', 'users', 'db_skills'));
        }
    }
    public function getPayments()
    {

        return view("admin.payments")->with("payments", Payments::orderBy("id", "DESC")->get());
    }

    public function updateCandidateResume(Request $request, Utils $utils)
    {
        $request->validate([
            "identity" => "required",
            "resume" => "required",
        ]);

        $identity = $request->get("identity");
        if($request->hasFile('resume')){
            $utils = new Utils();
            $resume = $utils->UploadFile($request->file("resume"), "resumes");
            User::where("identity", $identity)->update(["resume" => $resume["filePath"]]);
        }

        return Redirect::back()->with("response", "Candidate Resume updated successfully.");

    }
    public function updateCandidateReview(Request $request)
    {

        $request->validate([
            "id" => "required",
            "approved" => "required"
        ]);

        $approved =  $request->get("approved");
        CustomerRating::where("user_id", $request->get("id"))
            ->where("email", $request->get("email"))
            ->update(["approved" =>$approved]);
        if ($approved == 1)
            return Redirect::back()->with("message", "Review Activated successfully.");
        else
            return Redirect::back()->with("message", "Review Deactivated successfully.");

    }

    public function getCandidateReview(Request $request)
    {
        $customer_rating = CustomerRating::orderBy("created_at", "DESC")->get(["email", "fullname", "review", "created_at", "approved", "user_id"]);
        return view('admin.reviews', compact('customer_rating'));
    }
    public function candidateAssignLogs(Request $request)
    {
        $identity = $request->get("user_id");

        $user_id = User::where("identity", $identity)->value("id");

        $logs = ArtisansAssignmentLogs::query(function ($query){
            $query->select("approved");
        })->with(['artisan' => function ($query) {
            $query->select("id", "full_name");
        }, 'jobs'=> function ($query) {
            $query->select("id", "job_title", "industry");
        }, 'employer'=> function ($query) {
            $query->select("id", "full_name");
        }, 'artisanMerge' =>  function ($query) {
            $query->select("id", "identity");
        }])->where("artisan_id", $user_id)->get();

        return view('admin.artisans_assignment_logs', compact('logs'));



    }
    public function sendClientEmail(Request $request)
    {

        $identity =  $request->get("id");
        $email =  EmployerJobs::where("identity", $identity)->value("email");

        $details = [
            "job_title" => EmployerJobs::where("identity", $identity)->value("job_title"),
        ];

        Mail::to($email)->send(new AssignedNewCandidateNotification($details));
        return Redirect::back()->with("response", "Email Sent Successfully");
    }

    public function activateCandidates(Request $request)
    {

        $request->validate([
            "identities" => "required"
        ]);
        foreach ($request->get('identities') as $key => $value) {
//            echo $value. "<br />";
            $user = User::where("identity", $value)->firstOrFail();
            $user->status = 1 ;
            $user->save();

        }

        return response()->json(["msg" => "success", "data" => "Candidates Activated Successfully"], 200);
    }
    public function assignRecruiterToJob(Request  $request)
    {

        $request->validate([
            "identity" => "required|string"
        ]);

        $updateEmployerJob =  EmployerJobs::where("id", $request->get("identity"))->update(["recruiter_id" => $request->get("recruiter")]);

        if($updateEmployerJob){
            return Redirect::route("employer.job.index")->with("response", "Recruiter Assigned Successfully.");
        }


    }
    public function assignRecruiter(Request $request)
    {
        $request->validate([
            "id" => "required|string"
        ]);

        $id = $request->get('id');

        return view("admin.assignRecruiter", compact("id"));
    }
    public function addCandidateToFeatured(Request $request)
    {
        $id =  $request->get("id");
        $candidates = User::where("identity", $id)->firstOrFail();
        $candidates->featured = !$candidates->featured;
        $candidates->save();
        if ( $candidates->featured == 1)
            return Redirect::back()->with("response", "Candidate has been added to Featured Candidates Successfully.");
        else
            return Redirect::back()->with("response", "Candidate has been removed from Featured Candidates Successfully.");
    }
    public function moveJobToFeature(Request $request)
    {
        $id =  $request->get("id");
        $employerJobs = EmployerJobs::where("identity", $id)->firstOrFail();
        $employerJobs->featured = !$employerJobs->featured;
        $employerJobs->save();
        if ( $employerJobs->featured == 1)
            return Redirect::back()->with("response", "Job has been added to Featured Job Successfully.");
        else
            return Redirect::back()->with("response", "Job has been removed from Featured Job Successfully.");

    }
    public function getCandidateJobPlacements($id)
    {
        $user_id = User::where("identity", $id)->value("id");
        $merging  = ArtisansAssignmentLogs::where("artisan_id", $user_id)->get();
        return view("admin.artisanJobPlacement", compact("merging"));
    }

    public function endorsedCandidates()
    {
        $skillAssessmentAverage =  SkillAssessmentAverage::with(["user", "artisansAssignedSkills"])->orderBy("created_at", "DESC")->get();
        return view("admin.endorsedCandidate", compact("skillAssessmentAverage"));
    }
    public function saveReview(Request $request)
    {
        $full_name = User::where('id', $request->get("employers"))->value("full_name");
        $email = User::where('id', $request->get("employers"))->value("full_name");

        if(!User::where('id', $request->get("employers"))->where("identity", $request->get("user_id"))->exists())
            $data = new CustomerRating();
        $data->fullname = $full_name;
        $data->email    = $email;
        $data->review   = $request->get("review");
        $data->user_id  = $request->get("user_id");
        $data->save();

        return Redirect::back()->with("response", "Review Added Successfully.");
    }
    public function addReview()
    {
        $employers =  User::where('role', 'Employer')->orderBy("created_at", "DESC")->get();
        $candidates =  User::where('role', 'Artisan')->orderBy("created_at", "DESC")->get();

        return view("admin.addReview", compact("employers", "candidates"));
    }
    public function generateSkillAssignedId()
    {
        $skills =  ArtisanAssignedSkills::all();

        foreach($skills as $key => $value){
            if($value->skills != "null"){
                foreach (json_decode($value->skills, true) as $key => $skill){
                    ArtisansAssignedSkills::create([
                        "user_id" => $value->user_id,
                        "skills" => $skill
                    ]);
                }
            }
        }
    }
    public function generateSkillId()
    {
        $skillId = ArtisansAssignedSkills::all();
        foreach ($skillId as $key => $skill){
            $id = ArtisanSkill::where("name", $skill->skills)->value("id");
            echo $skill->id;
            $data = ArtisansAssignedSkills::find($skill->id);
            $data->artisan_skill_id = $id;
            $data->update();

        }
    }
    public function geeneratetSkillAssessmentMerging()
    {
        $skills = SkillAssessmentMerging::all();

        foreach($skills as $key => $skill){
            foreach ( json_decode($skill->skill_assessment_ids, true) as $key => $value){
                SkillAssessmentsMergings::create([
                    "user_id" => $skill->user_id,
                    "skill_assessment_ids" => $value,
                    "skill_type" => $skill->skill_type
                ]);
            }

        }

    }
    public function generateJobIdentity()
    {
        $jobs = EmployerJobs::all();

        foreach ($jobs as $job){
            EmployerJobs::where("id", $job->id)->update(["identity" => CommonHelpers::generateCramp("user")]);
        }
    }
    public function getBlockedUser($id)
    {
        $candidate_info = User::with("blockedCandidate")->findOrFail($id);
        return view("admin.blocked_user", compact("candidate_info"));
    }

    public function getSurveyReport()
    {
        $surveys = Survey::all();

        return view("admin.survey-report", compact("surveys"));
    }
    public function moveEmployerCandidateAssessment(Request $request)
    {
        $request->get("employers");
        Session::put("employer", $request->get("employers"));
        return Redirect::to("/user/". $request->get("candidate"));
    }

    public function deActivateClientPlan($id)
    {

        $client = ClientBankTransfers::where("trx_id", $id)->firstOrFail();
        ClientBankTransfers::where("trx_id","=", $id)->update(["status" => "INACTIVE"]);
        User::where("phone", $client->phone)->update(["package" => "FREE"]);
        return Redirect::back()->with("response", "Package Deactivated...");
    }
    public function updateClientBankTransfer($trx_ref)
    {
        $current_date = $date = date('Y-m-d h:m:s');
        $client = ClientBankTransfers::where("trx_id","=", $trx_ref)->firstOrFail();
        if($client->status === "INACTIVE"){
            return Redirect::back()->with("error", "Activate the package");
        }
        ClientBankTransfers::where("trx_id", $trx_ref)->update(["status" => "COMPLETED", "expiration_date" => $current_date]);
        return Redirect::back()->with("response", "Transaction Completed...");

    }
    public function getEmployerCandidateAssessment()
    {
        $employers =  User::where('role', 'Employer')->orderBy("created_at", "DESC")->get();
        $candidates =  User::where('role', 'Artisan')->orderBy("created_at", "DESC")->get();
        return view("admin.employerCandidateAssessment", compact('employers', 'candidates'));
    }

    public function activateClientPlan($id)
    {
        $client = ClientBankTransfers::where("trx_id", $id)->firstOrFail();
        ClientBankTransfers::where("trx_id","=", $id)->update(["status" => "ACTIVE"]);
        User::where("phone", $client->phone)->update(["package" => $client->package]);
        return Redirect::back()->with("response", "Package Activated...");
    }
    public function invoices()
    {
        $invoices = Invoices::with(["users"=> function ($query) {
            $query->select('id', 'full_name');
        }, "jobs" => function ($query) {
            $query->select('id', 'job_title');
        }])->orderBy("id", "DESC")->get();
        return view("admin.invoices")->with("invoices", $invoices);
    }
    public function updateClientPayment($trx_ref, $email)
    {
        $current_date = $date = date('Y-m-d h:m:s');
        Subscriptions::where("trx_ref", $trx_ref)->update(["status" => "COMPLETED", "expiration_date" => $current_date]);
        User::where("email", $email)->update(["package" => "Free"]);
        return Redirect::back()->with("response", "Transaction Completed...");
    }
    public function getClientPayments()
    {
        return view("admin.client_payments")->with("payments",  Subscriptions::with("user")->orderBy("created_at", "DESC")->paginate(25));
    }
    public function contactUsMessages(){
        return view("admin.contact_us_messages")->with("messages", ContactUs::orderBy("created_at", "DESC")->get());
    }
    public function updateRequest($id){
        try {
            $client_request = ClientNewRequest::find($id);
            $client_request->update(["status" => 1]);
            return Redirect::back()->with("msg", "Request Completed...");
        }catch (Exception $exception){
            Log::error($exception->getMessage());
        }
    }

    public function viewClientRequest($id){
        try {
            $client_request = ClientNewRequest::find($id);
            $client_requests = ClientNewRequest::orderBy("created_at", "DESC")->get();
            return view("admin.ViewClientRequest", compact("client_request"));
        }catch (Exception $exception){
            Log::error($exception->getMessage());
        }
    }

    public function getAllClientRequest(){
        try {
            $client_requests = HireMe::orderBy("created_at", "DESC")->get();
            return view("admin.all_client_requests", compact("client_requests"));
        }catch (Exception $exception){
            Log::error($exception->getMessage());
        }
    }
    public function addQuestion()
    {
//        return Hash::make("GetArtisans@247");
        $category =  BusinessCategory::all();
        return view("admin.question.create", compact("category"));
    }

    public function updateQuestion(Questions $questions, Request $request)
    {
        $questions = Questions::where("q_id", $request->id)->firstOrFail();
        $questions->update([
            "job_category_id" => $request->jobCategory,
            "job_title" => $request->jobTitle,
            "questions" => $request->question,
        ]);
        return Redirect::to("admin/secure/questions")->with("msg", "Questions updated successfully...");
    }

    public function getQuestion(Questions $questions, $id){
        $question = Questions::where("q_id", $id)->firstOrFail();
        $category =  BusinessCategory::all();
        return view("admin.question.edit", compact(["category", "question"]));
    }

    public function getQuestions(){
        return view("admin.question.index")->with("questions" , Questions::with(["users", "business_category"])->orderBy("created_at", "DESC")->get());
    }


    public function saveQuestion(Request $request)
    {

        // validate inputs
        $request->validate([
            "jobTitle.*" => "required",
            "jobCategory.*" => "required",
            "question.*" => "required"
        ]);
        // Get User inputs
        $req = $request->all();
        $jobCategory = $request->get("jobCategory");
        $jobTitle = $request->get("jobTitle");
        $question = $request->get("question");

        // Store into the database
        $question_db = new Questions();

        foreach($jobCategory as $key => $value){

            $question_db->job_category_id = $value;
            $question_db->job_title = $jobTitle[$key];
            $question_db->questions = $question[$key];
            $question_db->user_id = Auth::id();
            $question_db->q_id = Str::random(20);
            $question_db->save();

        }

        return Redirect::to("admin/secure/questions")->with("msg", "Questions posted successfully...");
    }

    public function getIndex(){

        if(Auth::user()){
            if(Auth::user()->user_status  == 0 ) {
                return back()->withInput()->with('error', "Account is disabled, contact admin");
            }else {
                return redirect()->route('admin.login');
            }

        }
        return view('admin.login');
    }

    public function postSignIn(Request $request){
        $this->validate($request,[
            'email'=>'required',
            'password'=>'required',
        ]);
        if(Auth::attempt([
            'email'=>$request->input('email'),
            'password'=>$request->input('password')
        ])){
            if( Auth::user()){
                if(Auth::user()->status  == 0 ) {
                    return back()->withInput()->with('error', "Account is disabled, contact admin");
                }
                if(Auth::user()->is_admin  == 1 || Auth::user()->is_admin == 4) {
                    return redirect()->route('admin.home');
                }else {
                    return back()->withInput()->with('error', "you are not allowed here!");
                }
            }
            return back()->withInput()->with('error', "Email Or Password didn't match");
        }
        return back()->withInput()->with('error', "Email Or Password didn't match");
    }


    public function getAdminIndex(){
        $messages = ChatMessages::groupBy('message_id')->count();
        $jobs = JobApplications::all()->count();
        $services = ArtisanServices::all()->count();
        $request = JobApplications::all()->count();
        $countVisitors = Visitors::value("visitors_by_link_count");
        $requests = User::leftJoin('agent_candidates', 'agent_candidates.candidate_id', '=', 'users.id')->where("role", "Artisan")->orderBy("users.created_at", "DESC")->paginate(20);
        return view('admin.dashboard', compact('messages','jobs','services','request','requests', 'countVisitors'));
    }

    public function screenedCandidates(Request $request)
    {
        if($request->ajax()) {
            $title = "Screened Candidates";

            $users = User::join("job_mergings", "job_mergings.user_id", "=", "users.id")
                ->where(function ($q) {
                    $q->where('job_mergings.approved', '=', 1);
                })
                ->distinct()
                ->orderBy("id", "DESC")
                ->paginate(20, [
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
                    "users.city"
                ]);
            return view('admin.sub_tables.artisan-mgt', compact('title', 'users'));
        }else{

            Session::forget('employer');
            $title = "Screened Candidates";
            $users = [];
            $users = User::join("job_mergings", "job_mergings.user_id", "=", "users.id")
                ->where(function ($q) {
                    $q->where('job_mergings.approved', '=', 1);
                })
                ->distinct()
                ->orderBy("id", "DESC")
                ->paginate(20, [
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
                    "users.city"
                ]);
            return view('admin/screened-candidate', compact('title', 'users'));

        }

    }
    public function userManagement(Request $request, Utils $utils)
    {

        Session::forget('employer');
        $title = "Artisan Management";
        $search_item = $request->get("search_item");
        $skill = $request->get("category");
        $location = $request->get("location");
        $db_skills = ArtisanSkill::orderBy("name", "ASC")->get();

        if($request->ajax()) {
            $users = "";
            $role = $request->get("role");
            if (!empty($role) && $role == "artisan") {
                if (!empty($location) && !empty($skill) && !empty($search_item)){
                    $users = $utils->getArtisanByLocationAndSkillAndSearchItem($skill, $role, $location, $search_item);
                }else if (!empty($search_item) && !empty($skill)){
                    $users = $utils->getArtisan($skill, $role, $search_item);
                }else if (!empty($location) && !empty($skill)){
                    $users = $utils->searchArtisansWithLocationAndCategory($location, $skill);
                }elseif (!empty($location) && !empty($search_item)){
                    $users = $utils->searchArtisansWithLocationAndItem($search_item, $location);
                }elseif (!empty($skill)){
                    $users = $utils->searchArtisansWithOnlyCategory($request, $skill);
                }else if (!empty($location)){
                    $users = $utils->getArtisanByLocation($role, $location);
                }else if (!empty($search_item)){
                    $users =  $utils->searchArtisans($request, $search_item);
                }else{
                    $users =  $utils->getAllArtisans($request, $search_item);
                }
            }else if($role == "employer"){
                $users = $utils->getEmployer($role, $search_item);
            }
            return view('admin.sub_tables.artisan-mgt', compact('title', 'users'))->render();
        }else{
             $users =  $utils->getAllArtisans($request, $search_item);
            return view('admin/user-mgt', compact('title', 'users', 'db_skills'));
        }
    }

    public function morUserManagement()
    {
        $title = "Artisan Management";
        $users = User::paginate(20);
        return view('admin.sub_tables.artisan-mgt', compact('title','users'));

    }
    public function searchArtisan(){
        $title = "Search Artisan";
        $services = BusinessCategory::orderBy("title", "ASC")->get(["id", "title"]);
        $states = NaijaStates::all();
        return view('admin/search-artisan', compact('title', 'services', 'states'));

    }
    public function userManagementCreate(Request $request){
        $title = "Artisan Management";
        $states = States::all();
        $category  = BusinessCategory::all();
        return view('admin/create-artisan', compact('title','states','category'));
    }

    public function registerAsArtisan(Request $request) {

        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:25',
            'phone' => 'required|numeric',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $state = States::where('id',$request["state"])->value('name');

        $post = new User();
        $post->role = $request["Role"];
        $post->full_name = $request["fullname"];
        $post->email = $request["email"];
        $post->password = bcrypt($request["password"]);
        $post->phone = $request["phone"];
        $post->date_of_birth = $request["DateOfBirth"];
        $post->street_address = $request["StreetAddress"];
        $post->city = $request["state_area"];
        $post->state = $state;
        $post->work_experience = $request->WorkExperience;
        $post->business_category = $request->BusinessCategory;
        $post->business_name = $request->Title;
        $post->website_address = $request->WebsiteAddress;
        $post->service_description = $request->ServiceDescription;
        $post->identity            = CommonHelpers::generateCramp("user");

        $post->save();
        //sending email
        $details    =   [
            'name'=>$request["fullname"],
        ];
        Mail::to($request["email"])->send(new WelcomeToArtisanOga($details));

        return back()->withInput()->with('response','Registration was successfully');
    }

    public function deleteEmployer(Request $request)
    {
        $employer = User::where("identity", $request->get("id"))->firstOrFail();
        $employer->delete();
        return back()->withInput()->with('response','Client Deleted Successfully.');

    }

    public function employerManagement(Request $request){
        $title = "Employer Management";

        if($request->ajax()) {
            if (!empty($request->get("search_item"))) {
                $employer = $request->get("employer");
                if ($employer != "undefined") {

                }
            }else{
                $users = User::where('Role', '=', "Employer")->orderBy("created_at", "DESC")->orderBy('id', 'DESC')->paginate(20);
                return view('admin.sub_tables.artisan-mgt', compact('title', 'users'));
            }
        }else{
            $users = User::where('Role','=', "Employer")->orderBy('id','DESC')->paginate(20);
            return view('admin/user-mgt', compact('users','title'));
        }
    }

    public function employerManagementCreate(){
        $title = "Employer Management";
        $states = States::all();
        $category  = BusinessCategory::all();
        $countries  = Countries::all();
        return view('admin/create-employer', compact('countries','title','states','category'));
    }

    public function editJob(Request $request)
    {
        $identity = $request->get("identity");
        if(isset($identity) && !empty($identity)){
            $jobs = EmployerJobs::where('identity',$identity)->get();
            foreach ($jobs as $row){
                $row['state_id'] = States::where('name', $row->state)->value('id');
            }
            $category =  Category::all();
            $states = States::all();
            $countries = Countries::all();
            return view('employers.job_edit',compact('jobs','category','states','countries'));

        }else{
            return Redirect::back()->withInput()->with('response','ID Not Found');
        }
    }
    public function getJobs(Request $request){
        $title = "Employer Management";
        $search_item =  $request->get("search_item");
        if($request->ajax()) {
            $jobs = "";
            if (!empty($search_item)) {
                $jobs = EmployerJobs::leftJoin("users", "employer_jobs.user_id", "=", "users.id")
                    ->leftJoin("recruiters", "employer_jobs.recruiter_id", "=", "recruiters.id")
                    ->leftJoin("invoices", "employer_jobs.invoice_id", "=", "invoices.id")
                    ->orderBy("employer_jobs.created_at", "DESC")
                    ->where(function ($q) use ($search_item) {
                        $q->where('employer_jobs.job_title', 'like', '%' . $search_item . '%')
                            ->orWhere('users.full_name', 'like', '%' .$search_item . '%')
                            ->orWhere('users.email', 'like', '%' .$search_item . '%')
                            ->orWhere('employer_jobs.job_title', 'like', '%' .$search_item . '%')
                            ->orWhere('recruiters.name', 'like', '%' .$search_item . '%')
                            ->orWhere('employer_jobs.industry', 'like', '%' .$search_item . '%')
                            ->orWhere('users.phone', 'like', '%' . $search_item . '%');
                    })
                    ->select([
                        "employer_jobs.id as id",
                        "employer_jobs.identity as identity",
                        "employer_jobs.industry",
                        "invoices.package",
                        "employer_jobs.job_title as job_title",
                        "employer_jobs.status as status",
                        "employer_jobs.url as url",
                        "employer_jobs.closed as closed",
                        "employer_jobs.office_address",
                        "users.identity as identity",
                        "users.full_name as firstname",
                        "recruiters.name as name",
                        "users.email as email",
                        "employer_jobs.created_at",

                    ])
                    ->paginate(20);

                return view('admin.sub_tables.employer-jobs', compact('title','jobs'))->render();

            } else {
                $jobs  = EmployerJobs::with(["invoices", "recruiters", "users"])->orderBy('created_at','DESC')->paginate(20);
                return view('admin.sub_tables.employer-jobs', compact('title','jobs'))->render();

            }
        }else{
            $jobs  = EmployerJobs::with(["invoices", "recruiters", "users"])->orderBy('created_at','DESC')->paginate(20);
            return view('admin/employer-jobs', compact('title','jobs'));
        }


    }

    public function ApproveEmployerJobs(Request $request){

        $post = EmployerJobs::find($request->id);
        $post->status = $request->status;
        $post->update();
        return back()->withInput()->with('response','Updated successfully');

    }
    public function deactivateEmployerJobs(Request $request){

        $status = 0;
        $post = EmployerJobs::find($request->id);
        $post->closed = !$post->closed;
        $status = $post->closed;
        $post->update();
        if ($status == 0)
            return back()->withInput()->with('response','Job activated successfully');
        else
            return back()->withInput()->with('error','Job Deactivated successfully');


    }

    public function createEmployerAccount(Request $request){

        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:25',
            'phone' => 'required|numeric',
            'email' => 'required|string|email|max:255|unique:users',
//            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $state = States::where('id',$request->state)->value('name');

        $password = Str::random(8);
        $post = new User();
        $post->role = "Employer";
        $post->full_name = $request->fullname;
        $post->email = $request->email;
        $post->password = bcrypt($password);
        $post->phone = $request->phone;
        $post->business_name = $request->company;
        $post->country = $request->country;
        $post->state = $state;
        $post->city =  $request->city;
        $post->is_admin = 2;
        $post->status = 1;
        $post->gender = $request->gender;;
        $post->identity = CommonHelpers::generateCramp("user");
        $post->save();

        $user = User::find($post->id);

        $details    =   [
            'fullname'=> $request->fullname,
            "identity" => $user->identity
        ];

        Mail::to( $request->email)->send(new ClientAccountDetailsMail($details));

        return back()->withInput()->with('response','Registration was successfully');
    }

    public function updateAvailability(Request $request){
        $count = JobMerging::where("user_id", $request->get("id"))->where("approved", 5)->count();
        if($count > 0){
            $id = JobMerging::where("user_id", $request->get("id"))->where("approved", 5)->value("id");
            JobMerging::where("id", $id)->update(["approved" => 4]);
            $experience_count = Experience::where("user_id", $request->get("id"))->where("end_year", "present")->count();
            $month = date("M");

            Experience::where("user_id", $request->get("id"))->where("end_year", "present")->update(["end_year" => $month ."(" . date("Y") . ")"]);
            User::where("id", $request->get("id"))->update(["availability" => "availability"]);
            return back()->withInput()->with('response', "Updated successfully");

        }else{
            User::where("id", $request->get("id"))->update(["availability" => $request->get("availability")]);
            return back()->withInput()->with('response', "Updated successfully");

        }
    }

    public function extractEndYear(){
        $experience = Experience::all();

        foreach ($experience as $item) {
            print  $item->year . "<br />";
            $year = explode("-", $item->year);
            Experience::where("id", $item->id)->update(["year" => $year[0], "end_year" => $year[1]]);
        }
    }
    public function activateCandidate(Request $request){
        $user =  User::where("phone", $request->id)->firstOrFail();
        $user->status = 1;
        $user->update();
        $userData = User::where("phone", $request->id)->firstOrFail();
        $data = [
            "full_name" => $userData->full_name
        ];
        if ($request->role == "Artisan")
            Mail::to($userData->email)->send(new ActivateMail($data));

        return back()->withInput()->with('response', "Updated successfully");

    }

    public function deActivateCandidate(Request $request){

        $user =  User::where("email", $request->id)->firstOrFail();
        $user->status = 0;
        $user->update();
        return back()->withInput()->with('response', "Updated successfully");
    }


    public function createBusinessCategory(){
        return view('admin/add_business_cat');
    }

    public function createLocation(){
        $state = States::all();
        return view('admin/add_location', compact('state'));
    }

    public function getMergingIndex(Request $request){

        if(!empty($request->segment(5))){
            $jobs = EmployerJobs::orderBy('id','DESC')->where('id', $request->segment(5))->get();
        }else {
            $jobs = EmployerJobs::orderBy('id','DESC')->get();
        }

        foreach ($jobs as $row){
            $row->full_name  = User::where('id', $row->user_id)->value('full_name');
        }

        $candidate = User::where('role',"Artisan")->orderBy("id", "DESC")->where('status', 1)->get();
        return view('admin/merging', compact('jobs','candidate'));
    }

    public function saveMergingRequest(Request $request, Utils $utils, ChatConroller $chatController){


        /**
         * Check if Job is already Assign to Candidate
         */
        $request->validate([
            "job_id" => "required",
            "candidate_id" => "required",
        ]);

        $candidate_identity = $request->candidate_id;
         $user =  User::where("identity", $candidate_identity)->firstOrFail();

//        if ($user->scheduled_for_interview == 0)
//            return Redirect::back()->with("error", "Candidate has not been scheduled for Employability Training");


        $job = EmployerJobs::where("identity", $request->job_id)->first();
        $job_id = $job->id;
        $employer_id = $job->user_id;
        $candidate_id = $user->id;
        $identity = CommonHelpers::generateCramp("job");
        if (JobMerging::where("user_id", $candidate_id)->where("approved", 5)->count() > 0){
            return Redirect::back()->with("error", "Kindly update his availability.");
        }else{

            if (!JobMerging::where("job_id", $job_id)->where("user_id", $candidate_id)->exists()){
                $job_title = EmployerJobs::where("id", $job_id)->value("job_title");

                $details = [
                    "full_name" => User::where("id", $employer_id)->first()->full_name,
                    "job_title" => $job_title,
                    "candidate_name" => $user->full_name,
                    "job" => EmployerJobs::where("id",$job_id)->value("job_title"),
                    "company_name" => User::where("id", $employer_id)->value("company_name")
                ];
//                Mail::to($request["email"])->send(new ClientJobMerging($details));

                $post = new JobMerging();
                $post->job_id =  $job_id;
                $post->user_id = $candidate_id;
                $post->employer_id = $employer_id;
                $post->identity = $identity;
                $post->status = 2;
                $post->approved = 0;
                $post->save();
                $employer_id = JobMerging::where("job_id", $job_id)->value("employer_id");
                $company_name = User::where("id", $employer_id)->value("company_name");
                $year = date("Y");
                $month = date("M");

                ArtisansAssignmentLogs::firstOrCreate(
                    [
                        "artisan_id" => $candidate_id,
                        "job_id" => $job_id,
                        "employer_id" => $employer_id,
                        "job_merging_id" => $post->id,
                    ],
                    [
                        "recruiter_id" => 1,
                        "identity" => CommonHelpers::generateCramp("logs"),
                        "approved" => 1
                    ]
                );


//                $data = $this->prepareStoreData($candidate_identity, $employer_id);
//
//                $previousChat = $this->getPreviousChat($data["otherUserId"], $employer_id);
//
//                if ($previousChat === null) {
//                     $previousChat = Chat::create($data['data']);
//
//                    $previousChat->participants()->createMany([
//                        [
//                            'user_id' => $data["userId"],
//                            'other_user_id' => $data["otherUserId"],
//                            'identity' => $data["data"]["identity"],
//                            'chat_identity' =>  $previousChat->identity,
//                        ],
//                        [
//                            'user_id' => $data["otherUserId"],
//                            'other_user_id' => $data["otherUserId"],
//                            'identity' => $data["data"]["identity"],
//                            'chat_identity' => $previousChat->identity,
//                        ]
//                    ]);
//
//                    $previousChat->refresh()->load('lastMessage.user', 'participant.user');
//                }

                return Redirect::back()->with("response", "Candidate assigned to employer successfully...");

            }else{
                return Redirect::back()->with("response", "Candidate Already Assigned");

            }

        }
    }


    private function getPreviousChat(int $otherUserId, int $userId): mixed
    {

        return Chat::where('is_private', true)
            ->whereHas('participants', function ($query) use ($userId, $otherUserId) {
                $query->where('user_id', $userId);
                $query->where('other_user_id', $otherUserId);
            })
            ->first();
    }

    private function  prepareStoreData($receiver_identity, $auth_id)
    {

        $otherUserId =  User::where("identity", "=", $receiver_identity)->first()->id;
        $data["created_by"] = $auth_id;
        $data["user_id"] = $auth_id;
        $data["identity"] = CommonHelpers::generateCramp("user");
        $data["other_user_id"] =  $otherUserId;


        return $chatInfo = [
            'otherUserId' => $otherUserId,
            'userId' => $auth_id,
            'data' => $data
        ];
    }
    public function createChat(Request $request, \App\Utils\Utils $utils, ChatConroller $chat)
    {

        if (!Auth::user())
            return $utils->message("Error", "Unauthorized Access", 400);

        $auth_id =  auth('sanctum')->user()->id;

       return $data = $chat->prepareStoreData($request, $auth_id);
        if ($auth_id === $data["otherUserId"]){
            return $utils->message("error", "You can not create a chat with your own", 400);
        }

        $previousChat = $chat->getPreviousChat($data["otherUserId"], $request, $utils);


        if($previousChat === null){

            $previousChat = Chat::create($data['data']);
            $previousChat->participants()->createMany([
                [
                    'user_id' => $data["userId"],
                    'chat_identity' => $previousChat->identity,
                    'identity' => CommonHelpers::generateCramp("user"),
                    'other_user_id' => $data["otherUserId"],
                ],
                [
                    'user_id' => $data["otherUserId"],
                    'chat_identity' => $previousChat->identity,
                    'identity' => CommonHelpers::generateCramp("user"),
                    'other_user_id' => $data["otherUserId"],
                ],
            ]);
            $previousChat->refresh()->load('lastMessage.user', 'participants.user');
        }
        return $utils->message("success", $previousChat, 200);
    }
    public function saveLocation(Request $request){

        if(!empty($request->category_id)){

            $check = Locals::where('local_name', $request->cat_name)->count();
            if($check > 0){
                return back()->withInput()->with('error', $request->cat_name."Already exist");
            }
            $post = new Locals;
            $post->state_id =  $request->category_id;
            $post->local_name = $request->cat_name;
        } else{
            $check = States::where('name', $request->cat_name)->count();
            if($check > 0){
                return back()->withInput()->with('error', $request->cat_name."Already exist");
            }
            $post = new States;
            $post->name = $request->cat_name;
        }
        $post->save();
        return back()->withInput()->with('response', "added successfully");

    }

    public function saveBusinessCategory(Request $request): RedirectResponse
    {

        $post = new BusinessCategory;
        $post->title = $request->cat_name;
        $post->url =  CommonHelpers::create_unique_slug($request->cat_name,"business_categories","url",NULL,NULL);
        $post->save();

        return back()->withInput()->with('response', "added successfully");


    }

    public function artisanServices(){

        $artisan_services = ArtisanServices::all();
        return view('admin/artisan_services', compact('artisan_services'));
    }

    public function businessServices(){

        $business = BusinessCategory::all();
        return view('admin/business_category', compact('business'));
    }

    public function allApplicant(){
        if(isset($_GET["search"])){
            $search = $_GET["search"];
            $job_applicant = User::where('full_name', 'LIKE', '%'.$search.'%')
                ->orWhere('email', 'LIKE', '%'.$search.'%')
                ->orWhere('phone', 'LIKE', '%'.$search.'%')
                ->get();
        }else{
            $job_applicant = User::leftJoin('job_mergings', 'users.id', '=', 'job_mergings.user_id')
                ->where("users.availability", "!=", "HIRED")
                ->where("job_mergings.approved", 0)
                ->distinct()
                ->orderBy("job_mergings.created_at", "DESC")->get();
        }
        return view('admin/applicant', compact('job_applicant'));
    }
    public function assignedApplicants($id){
        if(isset($_GET["search"])){
            $search = $_GET["search"];
            $job_applicant = User::leftJoin('users', 'users.id', '=', 'job_mergings.user_id')
                ->where('users.full_name', 'LIKE', '%'.$search.'%')
                ->orWhere('users.email', 'LIKE', '%'.$search.'%')
                ->orWhere('users.phone', 'LIKE', '%'.$search.'%')
                ->orderBy("job_mergings.created_at", "DESC")
                ->get();
        }else{
            $job_applicant = JobMerging::leftJoin('users', 'users.id', '=', 'job_mergings.user_id')
                ->where("job_mergings.job_id", $id)
                ->where("job_mergings.approved", 5)
                ->orderBy("job_mergings.created_at", "DESC")->get();
        }
        return view('admin/applicant', compact('job_applicant', 'id'));
    }
    public function allApplicants($id){
        if(isset($_GET["search"])){
            $search = $_GET["search"];
            $job_applicant = User::leftJoin('users', 'users.id', '=', 'job_mergings.user_id')
                ->where('users.full_name', 'LIKE', '%'.$search.'%')
                ->where("job_merging.approved", ">", 0)
                ->orWhere('users.email', 'LIKE', '%'.$search.'%')
                ->orWhere('users.phone', 'LIKE', '%'.$search.'%')
                ->orderBy("job_mergings.created_at", "DESC")
                ->get();
        }else{
            $id = EmployerJobs::where("id", $id)->value("id");
            $job_applicant = JobMerging::leftJoin('users', 'users.id', '=', 'job_mergings.user_id')
                ->where("job_mergings.job_id", $id)
                ->orderBy("job_mergings.created_at", "DESC")->get([
                    "users.availability",
                    "users.phone",
                    "users.work_experience",
                    "users.full_name",
                    "users.identity",
                    "users.profile_image",
                    "job_mergings.id",
                    "user_id",
                    "job_mergings.job_id",
                    "job_mergings.status",
                    "job_mergings.approved",
                    "job_mergings.employer_id",
                    "job_mergings.status",
                    "job_mergings.approved",
                    "job_mergings.user_id",
                    "job_mergings.updated_at",
                    "job_mergings.created_at AS assigned_date",
                    "job_mergings.identity AS job_merging_identity",

                ]);
        }
        return view('admin/applicant', compact('job_applicant', 'id'));
    }

    public function approveApplication(Request $request, $job_id, $user_id, $employer_id){


        JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->update(["approved" => 1]);
        User::where("id", $user_id)->update(["availability" => 'Screened']);
        $job_merging_id =  JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->value("id");
        $job_title = EmployerJobs::where("id", $job_id)->value("job_title");
        $to_name = User::where("id", $user_id)->value("full_name");
        $to_email = User::where("id", $user_id)->value("email");
        $employer_email = User::where("id", $employer_id)->value("email");
        $details = [
            "job_title" => $job_title,
            "candidate_name" => $to_name,
            "job" => EmployerJobs::where("id",$job_id)->value("job_title"),
            "company_name" => User::where("id", $employer_id)->value("company_name")
        ];

        ArtisansAssignmentLogs::create([
            "artisan_id" => $user_id,
            "job_id" => $job_id,
            "employer_id" => $employer_id,
            "recruiter_id" => 1,
            "job_merging_id" => $job_merging_id,
            "identity" =>  CommonHelpers::generateCramp("logs"),
            "approved" => 1
        ]);
        return Redirect::back()->with("response", "Application approved...");


    }

    public function rejectApplication(Request $request){
        $job_id = $request->get("job_id");
        $user_id = $request->get("user_id");
        $employer_id = $request->get("employer_id");
        $job_merging_id = $request->get("job_merging_id");


        if(User::where("id", $user_id)->count() > 0){
            JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->update(["approved" => 6]);
            $job_title = EmployerJobs::where("id", $job_id)->value("job_title");

            $to_email = User::where("id", $user_id)->get("email");
            $details = [
                "job_title" => $job_title,
                "full_name" => User::where("id", $user_id)->value("full_name"),
                "job" => EmployerJobs::where("id", $request->get("job_id"))->value("job_title"),
                "company_name" => User::where("id", $employer_id)->value("company_name")
            ];

            $user = User::find($user_id);
            $user->availability = "ACTIVELY SEARCHING";
            $user->update();

            if(!ArtisansAssignmentLogs::where("artisan_id", $user_id)->where("job_id", $job_id)->exists()){
                $artisanLogs = new ArtisansAssignmentLogs();
                $artisanLogs->job_id = $job_id;
                $artisanLogs->job_merging_id  = $job_merging_id ;
                $artisanLogs->artisan_id = $user_id;
                $artisanLogs->employer_id  = $employer_id;
                $artisanLogs->recruiter_id  = 1;
                $artisanLogs->approved  = 6;
                $artisanLogs->identity =  CommonHelpers::generateCramp("logs");
                $artisanLogs->save();

            }

            Mail::to($to_email)->send(new RejectJobApplication($details));
            return Redirect::back()->with("response", "Candidate Disqualified...");
        }

    }
    public function disqualifyApplication(Request $request, $job_id, $user_id, $employer_id, $job_merging_id){
        if(User::where("id", $user_id)->count() > 0){
            JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->update(["approved" => 6]);
            $job_title = EmployerJobs::where("id", $job_id)->value("job_title");

            $to_email = User::where("id", $user_id)->get("email");
            $details = [
                "job_title" => $job_title,
                "full_name" => User::where("id", $user_id)->value("full_name"),
                "job" => EmployerJobs::where("id", $request->get("job_id"))->value("job_title"),
                "company_name" => User::where("id", $employer_id)->value("company_name")
            ];

            $user = User::find($user_id);
            $user->availability = "ACTIVELY SEARCHING";
            $user->update();

            Mail::to($to_email)->send(new RejectJobApplication($details));
            return Redirect::back()->with("response", "Candidate Disqualified...");
        }

    }
    public function assignedEmployedCandidate(Request $request, $job_id, $user_id){

        JobMerging::where("job_id", $job_id)->where("user_id", "!=", $user_id)->update(["approved" => 2]);
        $employer_id = JobMerging::where("job_id", $job_id)->value("employer_id");
        $company_name = User::where("id", $employer_id)->value("company_name");
        $job_title = EmployerJobs::where("id", $job_id)->value("job_title");
        $year = date("Y");
        $month = date("M");
        if (JobMerging::where("user_id", $user_id)->where("approved", 5)->count() > 0){
            return Redirect::back()->with("error", "Kindly update his availability.");
        }else{
            JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->update(["approved" => 5]);
            $post = User::where("id", $user_id)->update(["availability" => "HIRED"]);
            Experience::create(["user_id" => $user_id, "title" => $company_name, "year" => $month . ', '. $year, "end_year" => 'present', "purpose" => $job_title]);
            return Redirect::to("survey-form")->with("response", "Candidate Accepted...");
        }
    }

    public function rejectCandidate($job_id, $user_id){

        $employer_id = JobMerging::where("job_id", $job_id)->value("employer_id");
        $company_name = User::where("id", $employer_id)->value("company_name");
        JobMerging::where("job_id", $job_id)->where("user_id", $user_id)->update(["approved" => 2]);
        Experience::where("user_id", $user_id)->where("title", $company_name)->delete();
        $post = User::where("id", $user_id)->update(["availability" => "Actively Searching"]);

//        return Redirect::back()->with("response", "Candidate Rejected...");
    }
    public function subscriptions(){
        $subscriptions = Subscription::all();
        return view('admin/subscriptions', compact('subscriptions'));
    }


    public function clientRequests(){
        $client_requests = ClientRequests::all();
        return view('admin/client_requests', compact('client_requests'));
    }

    public function locations(){

        $locations = States::all();
        foreach ($locations as $row){
            $row["area_count"] = Locals::where('state_id', $row->id)->count();
        }
        return view('admin/locations', compact('locations'));
    }

    public function getLocations(Request $request){
        $segment = $request->segment(5);
        $state_name = States::where('id', $segment)->value('name');
        $state = Locals::where('state_id',$segment)->get();
        foreach ($state as $row){
            $row["area_count"] = 0;
        }
        return view('admin/location_area', compact('state','state_name'));
    }

    public function getEmployerChats($id)
    {
        $employer_id = JobMerging::where("merge_identity", $id)->value("employer_id");
        $candidate_id = JobMerging::where("merge_identity", $id)->value("user_id");
        $role = User::where("id", $employer_id)->value("role");
        return view('admin.messaging.chat', compact("employer_id", "candidate_id", "role"));
    }
    public function getJobCandidates($id)
    {
        $candidates =  JobMerging::where("merge_identity", $id)->with(["users" => function($query) {
            $query->select(['identity', "id", 'full_name']);
        }])->get();
        return view('admin.messaging.artisans', compact('candidates'));

    }
    public function getEmployerJobs($id)
    {
        $jobs = JobMerging::where("merge_identity", $id)->with("employerJobs")->get();
        return view('admin.messaging.jobs', compact('jobs'));

    }
    public function chatMessage(){
        $messages = User::where('Role',"Artisan")->orderBy('id','DESC')->get();
        $employers =  DB::table('job_mergings')
            ->leftJoin('users', 'users.id', '=', 'job_mergings.employer_id')
            ->distinct()
            ->get(["job_mergings.merge_identity","users.id", "users.full_name"]);
        return view('admin.messaging.employer', compact('employers'));
    }

    public function chatMessage2(Request $request){

        $chat_mate = User::where('identity',  $request->segment(5))->get();
        $user_mate = User::where('id',  Auth::user()->id)->get();
        $message_id = $request->segment(5);

        $message_views =  ChatMessages::Where('initiator_id', Auth::user()->id)
            ->Where('sender_id',Auth::user()->id)
            ->Where('initiator_id',$chat_mate[0]['id'])
            ->Where('sender_id',$chat_mate[0]['id'])->get();
        $receiver_id = User::where('identity', $message_id)->value('id');



        return view('shared.messaging.messages_view', compact('message_views','receiver_id','message_id','chat_mate','user_mate'));
    }

    public function changePassword(){
        return view('admin/change-password');
    }

    public function getUserprofile($identity){
        $countries = Countries::all();
        $states         = States::all();
        $user = User::where("identity", $identity)->firstOrFail();
        $categories = Category::select(["id as cat_id", "name as cat_name"])->get();

        $skills =  ArtisanAssignedSkills::where("user_id", $user->id)->get();
        return view("admin.update_user_profile", compact('categories', 'skills', "countries", "states", "user"));
    }
    public function profile(){
        $states = States::all();
        return view('admin/profile',compact('states'));
    }

    public function getLogOut(){
        Auth::logout();
        return redirect()->route('index');
    }

    public function unblockCandidate(Request $request)
    {
        $post = User::find($request->id);
        $post->block = !$post->block;
        $post->update();
        return back()->withInput()->with('response', "Candidate unblocked successfully");

    }
    public function deletingExe(Request $request)
    {
        switch ($request->type) {
            case  "user_mgt" :
                $request->validate([
                    "message" => "required"
                ]);
                $post = User::find($request->get("user_id"));
                $post->block = 1;
                $post->update();

                $mailData = [
                    'title' => 'Reset your password',
                    'message' => $request->get("message"),
                    "full_name" => User::where("id", $request->get("user_id"))->value("full_name")
                ];
                Mail::to($request->get("email"))->send(new BlockCandidateMail($mailData));
                BlockMessage::create($request->except(["_token", "type", "email"]));
                return back()->withInput()->with('response', "Candidate blocked successfully");

                break;
            case  "subscriptions" :
                $post = Subscription::find($request->id);
                $post->delete();
                break;
            case  "business_category" :
                $post = BusinessCategory::find($request->id);
                $post->delete();
                break;
            case  "location" :
                $post = States::find($request->id);
                $post->delete();
                break;
            case  "location_state" :
                $post = Locals::find($request->id);
                $post->delete();
                break;
            case  "employers_job" :
                $post = EmployerJobs::find($request->id);
                $post->delete();
                break;
            case  "chat_message" :
                $post = ChatMessages::find($request->id);
                $post->delete();
                break;

            case  "services" :
                $post = ArtisanServices::find($request->id);
                $post->delete();
                break;
            default:
                return back()->withInput()->with('error', "no operations");

        }

        return back()->withInput()->with('response', "Candidate Updated successfully");

    }

    public function getChats(Request  $request)
    {
        try {
            $sender_id = $request->get("sender_id");
            $receiver_id = $request->get("receiver_id");
            $chats = ChatMessages::where(function ($query) use ($sender_id, $receiver_id){
                $query->where('sender_id', $sender_id)
                    ->orWhere("sender_id", $receiver_id);
            })->where(function ($query) use ($sender_id, $receiver_id){
                $query->where('receiver_id', $sender_id)
                    ->orWhere("receiver_id", $receiver_id);
            })->get();

            return response()->json(["success" => true, "data" => $chats]);

        }catch (\Http\Client\Exception $e){
            return response()->json(["error" => true, "data" => $e->getMessage()]);
        }
    }

    public function getAdminChats(Request  $request)
    {
        try {
            $sender_id = $request->get("employer_id");
            $receiver_id = $request->get("candidate_id");
            $chats = ChatMessages::with(["users" => function ($query) {
                $query->select(['id', 'role', 'full_name']);
            }])->where(function ($query) use ($sender_id, $receiver_id){
                $query->where('sender_id', $sender_id)
                    ->orWhere("sender_id", $receiver_id);
            })->where(function ($query) use ($sender_id, $receiver_id){
                $query->where('receiver_id', $sender_id)
                    ->orWhere("receiver_id", $receiver_id);
            })->get();

            return response()->json(["success" => true, "data" => $chats]);

        }catch (\Http\Client\Exception $e){
            return response()->json(["error" => true, "data" => $e->getMessage()]);
        }
    }

    public function sendMessage(Request $request){
        $request->validate([
            "sender_id" => "required|int",
            "receiver_id" => "required|int",
            "message" => "required|string"
        ]);

        try {
            $post = new ChatMessages();
            $post->sender_id = $request->sender_id;
            $post->receiver_id = $request->receiver_id;
            $post->messages = $request->message;
            $post->message_id = Str::random(30) ;
            $post->initiator_id = Str::random(30);
            $post->save();


            event(new MessageEvent($post, $post->updated_at));
            return response()->json(["success" => true, "data" => $post, "timestamp" => Carbon::parse($post->created_at)->format("d M, Y h:m:s")]);
        }catch (\Http\Client\Exception $e){
            return response()->json(["error" => true, "data" => $e->getMessage()]);

        }
    }

    public function UpdateProfilePhoto(Request $request ) {

        $id = Auth::user()->id;
        $passport = "";
        $logo = "";
        $post = User::find($id);
        $request->validate([
            "passport" => "sometimes|max:3000|mimes:png,PNG,jpg,jpeg,gif"
        ]);

        if(Storage::disk('public')->exists($post->profile_image) && Auth::user()->role == "Artisan"){
            if (!empty($post->profile_image)){
                Storage::disk('public')->delete($post->profile_image);
            }
        }
        if(Storage::disk('public')->exists($post->profile_image) && Auth::user()->role == "Employer"){
            if (!empty($post->profile_image)){
                Storage::disk('public')->delete($post->profile_image);
            }
        }

        if ($request->hasFile("passport") && Auth::user()->role == "Artisan") {
            if($request->hasFile('passport')){
                $utils = new Utils();
                $passport = $utils->UploadFile($request->file("passport"), "passports");
            }
        }else if ($request->hasFile("passport") && Auth::user()->role == "Employer"){
            if($request->hasFile('passport')){
                $utils = new Utils();
                $logo = $utils->UploadFile($request->file("passport"), "logos");
            }
        }
        // update account information
        if (Auth::user()->role == "Artisan")
            $post->profile_image =  $passport["filePath"];
        if (Auth::user()->role == "Employer")
            $post->profile_image =  $logo["filePath"];
        $post->save();

        return back()->withInput()->with('response','profile picture updated');
    }

    public function getProfilePhoto(){
        return view('admin.add_dp');
    }
}
