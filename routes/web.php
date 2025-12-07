<?php

use App\Models\EmployerJobs;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


######################################################
Route::namespace('App\Http\Controllers')->group(function () {
    Route::get('/test-auth', function (\Illuminate\Http\Request $request) {
        return $request->headers->all();
    });


//    Route::get('/clear-cache', function () {
//        $exitCode = Artisan::call('optimize:clear');
//        $cacheCode = Artisan::call('cache:clear');
//        return "Cache Cleared";
//    });
//
//    Route::get('/update-job-merging-table', function () {
//        $utils = new \App\Helpers\Utils();
//
//        $logs = \App\Models\ArtisansAssignmentLogs::all();
//        foreach ($logs as $log) {
//            $invoice =  \App\Models\JobMerging::where("id", $log->job_merging_id )->where("job_id", 0)->update([
//                "job_id" => $log->job_id
//            ]);
//        }
//    });
//    Route::get('/generate-transaction', function () {
//        $utils = new \App\Helpers\Utils();
//
//        $employer = \App\Models\ClientBankTransfers::all();
//        foreach ($employer as $item) {
//            $invoice =  \App\Models\Invoices::where("id", $item->id)->create([
//                "invoice_number" => $utils->generateInvoiceNumber(6),
//                "user_id" => $item->user_id,
//                "amount" => $item->amount,
//                "vat" => .07 * $item->amount,
//                "total" => $item->total,
//                "package" => $item->package,
//                "status" => 1,
//                "transaction_id" => \App\Helpers\CommonHelpers::generateCramp('user')
//            ]);
//            \App\Models\ClientBankTransfers::where("id", $item->id)->update([
//                "invoice_id" => $invoice->id,
//            ]);
//
//        }
//    });

    Route::get('/chat-messages', function () {
        return view("home.chat");
    });
    Route::get('/generate-education-identity', function () {
        $utils = new \App\Helpers\Utils();
        $employer = \App\Models\AwardsAndCertificates::all();
        foreach ($employer as $item) {
            $invoice =  \App\Models\AwardsAndCertificates::where("id", $item->id)->update([
                "identity" => \App\Helpers\CommonHelpers::generateCramp('job')
            ]);
        }
    });
    Route::get('/generate-experience-id', function () {
        $utils = new \App\Helpers\Utils();
        $employer = \App\Models\Education::all();
        foreach ($employer as $item) {
            $invoice =  \App\Models\Education::where("id", $item->id)->update([
                "identity" => \App\Helpers\CommonHelpers::generateCramp('logs')
            ]);
        }

        return "Id generation completed";
    });
    Route::get("check-websocket", function (){
        event(new \App\Events\ChatEvent());
    });



    Route::get('/chat/{i}',  ['uses' => 'Home\HomeController@chat']);
    Route::get('/login',  ['uses' => 'Home\HomeController@login']);
    Route::get('/chat-participants/{i}',  ['uses' => 'Home\HomeController@chatParticipants']);
    Route::post('/register/check-data',  ['uses' => 'Home\HomeController@checkData']);
    Route::get('/search-artisan',  ['uses' => 'Admin\AdminController@userManagement']);
    Route::get('/search-employer-jobs',  ['uses' => 'Admin\AdminController@getJobs']);
    Route::get('/generate-identity',  ['uses' => 'Admin\AdminController@generateJobIdentity']);
    Route::get('/generate-skill-assessment-merging',  ['uses' => 'Admin\AdminController@geeneratetSkillAssessmentMerging']);
    Route::get('/generate-skill-id',  ['uses' => 'Admin\AdminController@generateSkillId']);
    Route::get('/generate-artisan-skill-assigned-id',  ['uses' => 'Admin\AdminController@generateSkillAssignedId']);


    Route::get('/storage-link', function() {
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        return "done";
    });

    Route::group(['middleware' => ['web','auth.users'], 'prefix' => 'gateway'], function ()
    {
        Route::get('/dashboard', ['uses' => 'Auth\AuthController@redirectDashboard', 'as' => 'gateway.redirect']);
    });

    Route::post('/update-work-type', ['uses' => 'User\UserController@updateWorkType', 'as' => 'user.workType.update']);


    /**
     * GENERAL ACTION ROUTES
     */
    Route::group(['middleware' => ['web','auth.users'], 'prefix' => 'actions'], function ()
    {
        Route::post('delete', ['uses' => 'Admin\AdminController@deletingExe', 'as' => 'delete.exe']);
        Route::post('unblock', ['uses' => 'Admin\AdminController@unblockCandidate', 'as' => 'unblock.exe']);
        Route::post('/user/activate', ['uses' => 'Admin\AdminController@activateCandidate', 'as' => 'user.exe.activate']);
        Route::post('/user/deactivate', ['uses' => 'Admin\AdminController@deActivateCandidate', 'as' => 'user.exe.deactivate']);
        Route::post('profile/photo/save', ['uses' => 'Admin\AdminController@UpdateProfilePhoto', 'as' => 'profile.dp.save']);
        Route::post('message/send', ['uses' => 'Admin\AdminController@sendMessage', 'as' => 'message.send.save']);
        Route::get('message/get-chats', ['uses' => 'Admin\AdminController@getChats']);
        Route::get('message/get-admin-chats', ['uses' => 'Admin\AdminController@getAdminChats']);
    });


    /**
     * USER DASHBOARD ROUTES
     */
    Route::group(['middleware' => ['web','auth.users', 'inactivity.logout'], 'prefix' => 'user'], function ()
    {
        Route::post('/rate-employer', ['uses' => 'Home\HomeController@SubmitReviews', 'as' => 'index.user.review.employer.save']);
        Route::get('/experience/delete/{id}', ['uses' => 'User\UserController@deleteExperience']);
        Route::get('/dashboard', ['uses' => 'User\UserController@getAdminIndex', 'as' => 'user.home']);
        Route::get('/jobs', ['uses' => 'User\UserController@getJobs', 'as' => 'user.job']);
        Route::get('/services', ['uses' => 'User\UserController@getMyServices', 'as' => 'user.service']);
        Route::get('/services/add', ['uses' => 'User\UserController@addServices', 'as' => 'user.service.add']);
        Route::get('/services/{any}', ['uses' => 'User\UserController@getEditServices', 'as' => 'user.service.edit']);
        Route::post('/services/add/save', ['uses' => 'User\UserController@saveServices', 'as' => 'user.service.save']);
        Route::post('/services/update', ['uses' => 'User\UserController@updateService', 'as' => 'user.service.update']);
        Route::get('/messages', ['uses' => 'User\UserController@getMessages', 'as' => 'user.message']);
        Route::get('/messages/{id}', ['uses' => 'User\UserController@chatMessage2', 'as' => 'user.user.message2']);
        Route::get('/profile', ['uses' => 'User\UserController@getProfile', 'as' => 'user.profile']);
        Route::get('/profile/change-password', ['uses' => 'User\UserController@getChangePassword', 'as' => 'user.change.password']);
        Route::post('/profile/password/update', ['uses' => 'Home\HomeController@ChangeUserPassword', 'as' => 'user.settings.password.update']);
        Route::get('/profile/education/add', ['uses' => 'User\UserController@getEducation', 'as' => 'user.profile.education']);
        Route::get('/profile/experience/add', ['uses' => 'User\UserController@getExperience', 'as' => 'user.profile.experience']);
        Route::get('/profile/certifications', ['uses' => 'User\UserController@getCertifications', 'as' => 'user.profile.certifications']);
        Route::get('/profile/gallery', ['uses' => 'User\UserController@getGallery', 'as' => 'user.profile.gallery']);
        Route::post('/profile/gallery/delete', ['uses' => 'User\UserController@deleteWorkPhoto', 'as' => 'workPhoto.delete']);
        Route::post('/profile/gallery/save', ['uses' => 'User\UserController@UpdateGalleryPhoto', 'as' => 'user.profile.gallery.save']);

        Route::post('/profile/update/save', ['uses' => 'User\UserController@UpdateGalleryPhoto', 'as' => 'user.profile.update.save']);
        Route::patch('/profile/basic/update/save', ['uses' => 'User\UserController@updateProfile', 'as' => 'user.basic.profile.update.save']);
        Route::post('/profile/education/experience/awards/update/save', ['uses' => 'User\UserController@saveProfileUpdates', 'as' => 'user.additional.profile.update.save']);

        Route::get('/profile/photo/add', ['uses' => 'User\UserController@getProfilePhoto', 'as' => 'user.profile.photo']);
    });


    /**
     * EMPLOYERS DASHBOARD ROUTES
     */
    Route::group(['middleware' => ['web','auth.users', 'inactivity.logout'], 'prefix' => 'employer'], function ()
    {
        Route::any('/bank-transfer/submit', ['uses' => 'Employer\EmployerController@submitBankTransfer'])->name("employer.bank-transfer.submit");
        Route::any('/generate-invoice', ['uses' => 'Home\HomeController@generateInvoice'])->name("employers.generate-invoice");
        Route::get('/invoices',  ['uses' => 'Employer\EmployerController@invoices', 'as' => 'employers.invoices']);
        Route::get('/invoice/{id}',  ['uses' => 'Employer\EmployerController@payBalance', 'as' => 'employers.invoice']);
        Route::get('/generate/invoice/{id}',  ['uses' => 'Employer\EmployerController@showInvoice', 'as' => 'employers.showInvoice']);
        Route::get('/submit/bank-transfer',  ['uses' => 'Employer\EmployerController@submitBankTransfer', 'as' => 'employer.submitBankTransfer']);
        Route::post('/candidate/job/rejected', ['uses' => 'Employer\EmployerController@rejectCandidate', 'as' => 'employer.candidate.reject']);
        Route::get('/candidate/job/rejected-without-interview', ['uses' => 'Employer\EmployerController@rejectCandidateWithoutInterview', 'as' => 'employer.candidate.reject-without-interview']);
        Route::get('/profile/{identity}', ['uses' => 'Employer\EmployerController@profile']);
        Route::get('/get-user-tech-skills',  ['uses' => 'Employer\EmployerController@getUserTechSkills']);
        Route::get('/dashboard', ['uses' => 'Employer\EmployerController@getAdminIndex', 'as' => 'employer.home']);
        Route::get('/jobs', ['uses' => 'Employer\EmployerController@getJobs', 'as' => 'employer.job']);
        Route::get('/jobs/applicants/{i}', ['uses' => 'Employer\EmployerController@getApplications', 'as' => 'employer.applicant']);
        Route::get('jobs/request', ['uses' => 'Employer\EmployerController@getAddJobs', 'as' => 'employer.job.request']);
        Route::get('jobs/request/{id}', ['uses' => 'Employer\EmployerController@editJobs', 'as' => 'employer.job.request.edit']);
        Route::post('jobs/request/save', ['uses' => 'Employer\EmployerController@createJob', 'as' => 'employer.job.save']);
        Route::post('jobs/request/edit/save', ['uses' => 'Employer\EmployerController@EditJob', 'as' => 'employer.job.edit.save']);
        Route::get('/requests', ['uses' => 'Employer\EmployerController@getRequests', 'as' => 'employer.requests']);
        Route::get('/applicant/requests', ['uses' => 'Employer\EmployerController@allApplicant', 'as' => 'employer.applicant.requests']);
        Route::get('/messages', ['uses' => 'Employer\EmployerController@getMessages', 'as' => 'employer.message']);
        Route::get('/messages/{id}', ['uses' => 'Employer\EmployerController@chatMessage2', 'as' => 'employer.user.message2']);
        Route::get('/profile', ['uses' => 'Employer\EmployerController@getProfile', 'as' => 'employer.profile']);
        Route::get('/profile/update/change-password', ['uses' => 'Employer\EmployerController@getChangePassword', 'as' => 'employer.change.password']);
        Route::post('/profile/password/update', ['uses' => 'Employer\EmployerController@ChangeUserPassword', 'as' => 'employer.settings.password.update']);
        Route::post('/user/candidate/approve', ['uses' => 'Employer\EmployerController@approveCandidate', 'as' => 'employer.candidate.approved']);
        Route::get('/user/candidate/employed/{job_id}/{user_id}', ['uses' => 'Admin\AdminController@assignedEmployedCandidate', 'as' => 'employer.candidate.approve']);
        Route::get('/profile/photo/add', ['uses' => 'Employer\EmployerController@getProfilePhoto', 'as' => 'employer.profile.photo']);
    });


    /**
     * ADMIN DASHBOARD ROUTES
     */
    Route::group(['prefix' => 'partners'], function ()
    {
        Route::get('/sign-up', ['uses' => 'Agents\AgentController@signUp', 'as' => 'agents.sign-up']);
        Route::get('/verify', ['uses' => 'Agents\AgentController@verifyAgent', 'as' => 'agents.verify']);
        Route::post('/verify/save', ['uses' => 'Agents\AgentController@verifyAgentAndRedirect', 'as' => 'agents.verify.save']);
        Route::post('/agents/save', ['uses' => 'Agents\AgentController@saveSignUp', 'as' => 'agents.sign-up.save']);
        Route::get('/candidate/job-status', ['uses' => 'Admin\AdminController@candidateJobStatus']);


        Route::group(['middleware' => ['agent.validate', 'inactivity.logout']], function ()
        {
            Route::get('/dashboard', ['uses' => 'Agents\AgentController@dashboard', 'as' => 'agent.dashboard']);
            Route::get('/profile', ['uses' => 'Agents\AgentController@profile', 'as' => 'agent.profile']);
            Route::patch('/profile/save', ['uses' => 'Agents\AgentController@saveProfile', 'as' => 'agent.update.save']);
            Route::get('/jobs', ['uses' => 'Agents\AgentController@jobs', 'as' => 'agent.jobs']);
            Route::get('/candidate/view', ['uses' => 'Agents\AgentController@viewCandidate', 'as' => 'agent.candidate.view']);
            Route::get('/job/new', ['uses' => 'Agents\AgentController@newJob', 'as' => 'agent.new-job']);
            Route::get('/candidates', ['uses' => 'Agents\AgentController@candidates', 'as' => 'agent.candidates']);
        });
    });
    /**
     * ADMIN DASHBOARD ROUTES
     */
    Route::group(['middleware' => ['web','auth.users', 'inactivity.logout', 'admin.access'], 'prefix' => 'admin/secure'], function ()
    {
        Route::get('/profile/update/change-password', ['uses' => 'Employer\EmployerController@getChangePassword', 'as' => 'admin.change.password']);
        Route::group(['middleware' => ['web'], 'prefix' => '/skill'], function () {
            Route::get('/dashboard', ['uses' => 'Admin\AdminController@getAdminIndex', 'as' => 'admin.home']);
            Route::get('/assessment', ['uses' => 'Admin\SkillAssessmentController@index', 'as' => 'admin.user.skill-assessment']);
            Route::post('/save', ['uses' => 'Admin\SkillAssessmentController@store', 'as' => 'admin.user.save-skill']);
            Route::get('/create', ['uses' => 'Admin\SkillAssessmentController@create', 'as' => 'admin.user.add-skill']);
            Route::get('/edit/{id}', ['uses' => 'Admin\SkillAssessmentController@edit', 'as' => 'admin.user.edit-skill']);
            Route::post('/update/{id}', ['uses' => 'Admin\SkillAssessmentController@update', 'as' => 'admin.user.update-skill']);
        });
        Route::get('/agents',  ['uses' => 'Admin\AdminController@agents', 'as' => 'admin.agents']);
        Route::get('/update-job-candidate-status',  ['uses' => 'Admin\AdminController@updateJobCandidateStatus']);
        Route::get('/field-recruiters/candidates/all',  ['uses' => 'Admin\AdminController@candidateSearch'])->name('screened-candidate.field-recruiters');
        Route::get('/candidates/all',  ['uses' => 'Admin\AdminController@allCandidates'])->name('screened-candidate.all');
        Route::get('/agents/candidate',  ['uses' => 'Admin\AdminController@agentCandidates', 'as' => 'admin.agent.candidate.view']);
        Route::get('/agents/jobs',  ['uses' => 'Admin\AdminController@agentJobs', 'as' => 'admin.agent.jobs']);
        Route::get('/agents/accept',  ['uses' => 'Admin\AdminController@acceptAgent', 'as' => 'admin.agent.accept']);
        Route::get('/agents/block',  ['uses' => 'Admin\AdminController@blockAgent', 'as' => 'admin.agent.block']);
        Route::get('/agents/unblock',  ['uses' => 'Admin\AdminController@unBlockAgent', 'as' => 'admin.agent.unblock']);
        Route::get('/candidates/search',  ['uses' => 'Admin\AdminController@candidateSearch', 'as' => 'admin.agent.search']);


        Route::get('/update/invoice-and-payments',  ['uses' => 'Admin\AdminController@updatePayments', 'as' => 'admin.payment.update']);
        Route::patch('/payment/confirm',  ['uses' => 'Admin\AdminController@confirmPayment', 'as' => 'admin.payment.confirm']);
        Route::patch('/payment/confirm-payment',  ['uses' => 'Admin\AdminController@confirmPayment', 'as' => 'admin.payment.confirm-payment']);
        Route::patch('/payment/confirm-new-payment',  ['uses' => 'Admin\AdminController@confirmNewPayment', 'as' => 'admin.payment.confirm-new-payment']);
        Route::get('/add-note', ['uses' => 'Admin\AdminController@addNote', 'as' => 'admin.add-note']);
        Route::post('/save-note', ['uses' => 'Admin\AdminController@saveNote', 'as' => 'admin.add.note.save']);
        Route::get('/candidates-by-referral', ['uses' => 'Admin\AdminController@getCandidatesByReferral', 'as' => 'admin.candidate-by-referral']);
        Route::get('/candidate/reviews', ['uses' => 'Admin\AdminController@getCandidateReview', 'as' => 'admin.candidate.reviews']);
        Route::post('/candidate/reviews/approve', ['uses' => 'Admin\AdminController@updateCandidateReview', 'as' => 'admin.candidate.reviews.accept-review']);
        Route::post('/candidate/reviews/decline', ['uses' => 'Admin\AdminController@updateCandidateReview', 'as' => 'admin.candidate.reviews.decline-review']);
        Route::get('/client/email', ['uses' => 'Admin\AdminController@sendClientEmail', 'as' => 'admin.client.email']);
        Route::post('/candidates/activate', ['uses' => 'Admin\AdminController@activateCandidates']);
        Route::get('/user/search', ['uses' => 'Admin\AdminController@getUsers', 'as' => 'admin.featured-candidate.add']);
//        Route::post('/featured-candidate/add', ['uses' => 'Admin\AdminController@addCandidateToFeatured', 'as' => 'admin.featured-candidate.add']);
        Route::post('/featured-job/move/update', ['uses' => 'Admin\AdminController@moveJobToFeature', 'as' => 'admin.featured-job.move']);
        Route::get('/employer/review/add', ['uses' => 'Admin\AdminController@addReview', 'as' => 'admin.employer.review.add']);
        Route::post('/employer/review/add', ['uses' => 'Admin\AdminController@saveReview', 'as' => 'admin.employer.add-review']);
        Route::get('/job-placements/{i}', ['uses' => 'Admin\AdminController@getCandidateJobPlacements']);

        Route::get('/user/{i}/blocked', ['uses' => 'Admin\AdminController@getBlockedUser']);
        Route::get('/user/update/profile/{i}', ['uses' => 'Admin\AdminController@getUserprofile']);
        Route::post('/user/resume/upload', ['uses' => 'Admin\AdminController@updateCandidateResume'])->name("user.resume.upload");
        Route::get('/admin/survey-report', ['uses' => 'Admin\AdminController@getSurveyReport'])->name("admin.employer.survey");
        Route::get('admin/candidate/endorsed', ['uses' => 'Admin\AdminController@endorsedCandidates'])->name("admin.candidate.endorsed");
        Route::post('admin/employer/candidate-assessment', ['uses' => 'Admin\AdminController@moveEmployerCandidateAssessment'])->name("admin.employer.update-candidate-skill");
        Route::get('admin/employer/candidate/assessment', ['uses' => 'Admin\AdminController@getEmployerCandidateAssessment'])->name("admin.employer.skill-assessment");
        Route::get('/client/bank-transfer/activate/{trx_id}', ['uses' => 'Admin\AdminController@activateClientPlan']);
        Route::get('/client/bank-transfer/deactivate/{trx_id}', ['uses' => 'Admin\AdminController@deActivateClientPlan']);
        Route::get('/client/bank-transfer/transaction-completed/{trx_id}', ['uses' => 'Admin\AdminController@updateClientBankTransfer']);
        Route::get('/client/transaction-completed/{trx_ref}/{email}', ['uses' => 'Admin\AdminController@updateClientPayment']);
        Route::get('/extract-end-year', ['uses' => 'Admin\AdminController@extractEndYear']);
        Route::get('/contact-us', ['uses' => 'Admin\AdminController@contactUsMessages'])->name("admin.message.contactus");
        Route::get('/clientPayments', ['uses' => 'Admin\AdminController@getClientPayments'])->name("admin.client.card-payments");
        Route::get('/payments', ['uses' => 'Admin\AdminController@getPayments'])->name("admin.client.payments");
        Route::get('/invoices', ['uses' => 'Admin\AdminController@invoices'])->name("admin.invoices");


        // Question Routes
        Route::get('/admin-question', ['uses' => 'Admin\AdminController@addQuestion', 'as' => 'admin.addQuestion']);
        Route::get('/application/approve/{job_id}/{user_id}/{employer_id}', ['uses' => 'Admin\AdminController@approveApplication', 'as' => 'admin.application.approve']);
        Route::get('/application/reject', ['uses' => 'Admin\AdminController@rejectApplication', 'as' => 'admin.application.reject-application']);
        Route::get('/application/reject', ['uses' => 'Admin\AdminController@rejectApplication', 'as' => 'admin.application.reject']);
        Route::post('/save-question', ['uses' => 'Admin\AdminController@saveQuestion', 'as' => 'admin.questions.save']);
        Route::post('/update-question', ['uses' => 'Admin\AdminController@updateQuestion', 'as' => 'admin.questions.update']);
        Route::get('/questions', ['uses' => 'Admin\AdminController@getQuestions', 'as' => 'admin.questions']);
        Route::get('/question/{question_id}/edit', ['uses' => 'Admin\AdminController@getQuestion']);


        // Client Request Routes
        Route::get('/all-client-requests', ['uses' => 'Admin\AdminController@getAllClientRequest', 'as' => 'admin.client.request']);
        Route::get('/all-client-requests/view/{id}', ['uses' => 'Admin\AdminController@viewClientRequest']);
        Route::get('/all-client-requests/{id}', ['uses' => 'Admin\AdminController@updateRequest']);



        Route::get('/category/add', ['uses' => 'Admin\AdminController@createBusinessCategory', 'as' => 'admin.add.business.cat']);
        Route::post('/category/add/save', ['uses' => 'Admin\AdminController@saveBusinessCategory', 'as' => 'admin.add.business.cat.save']);


        Route::get('/location/add', ['uses' => 'Admin\AdminController@createLocation', 'as' => 'admin.add.cat']);
        Route::post('/location/add/save', ['uses' => 'Admin\AdminController@saveLocation', 'as' => 'admin.add.location.save']);

        Route::get('/request/merging', ['uses' => 'Admin\AdminController@getMergingIndex', 'as' => 'admin.request.merge']);
        Route::post('/request/merging/save', ['uses' => 'Admin\AdminController@saveMergingRequest', 'as' => 'admin.request.merge.save']);

        Route::get('/user/archive', ['uses' => 'Admin\AdminController@archiveCandidate', 'as' => 'admin.archive-artisan']);
        Route::get('/user/schedule-for-training', ['uses' => 'Admin\AdminController@scheduleForTraining', 'as' => 'admin.schedule-for-training']);
        Route::get('/user/management', ['uses' => 'Admin\AdminController@userManagement', 'as' => 'admin.user.mgt']);
        Route::get('/user/certificate/upload', ['uses' => 'Admin\AdminController@uploadCertificate', 'as' => 'admin.upload-certificate']);
        Route::post('/user/certificate/save', ['uses' => 'Admin\AdminController@saveCertificate', 'as' => 'admin.candidate.certificate.save']);
        Route::get('/user/add-experience', ['uses' => 'User\UserController@getExperience', 'as' => 'admin.user.add-experience']);
        Route::get('/user/edit-experience', ['uses' => 'User\UserController@getExperience', 'as' => 'admin.user.edit-experience']);
        Route::post('/user/update-experience', ['uses' => 'User\UserController@updateExperience', 'as' => 'user.additional.profile.update.experience']);
        Route::get('/user/candidates/screened', ['uses' => 'Admin\AdminController@screenedCandidates', 'as' => 'admin.candidates.screened']);
        Route::get('/user/management/search', ['uses' => 'Admin\AdminController@searchArtisan', 'as' => 'admin.user.search-artisan']);
        Route::post('/user/management/search-artisan', ['uses' => 'Admin\AdminController@userManagement', 'as' => 'admin.user.filter-artisan']);

        Route::get('/user/management/create', ['uses' => 'Admin\AdminController@userManagementCreate', 'as' => 'admin.user.mgt.create']);
        Route::post('/user/management/create/save', ['uses' => 'Admin\AdminController@registerAsArtisan', 'as' => 'admin.register.artisan']);

        Route::get('/employer/jobs', ['uses' => 'Admin\AdminController@getJobs', 'as' => 'employer.job.index']);
        Route::get('/employer/jobs/edit', ['uses' => 'Admin\AdminController@editJob', 'as' => 'admin.job.edit']);
        Route::post('/employer/jobs/updated', ['uses' => 'Admin\AdminController@ApproveEmployerJobs', 'as' => 'employer.job.index.updated']);
        Route::post('/employer/jobs/deactivate', ['uses' => 'Admin\AdminController@deactivateEmployerJobs', 'as' => 'employer.job.deactivate']);
        Route::post('/employer/jobs/assign-recruiter', ['uses' => 'Admin\AdminController@assignRecruiter', 'as' => 'employer.job.assign-recruiter']);
        Route::post('/employer/jobs/assign-recruiter-to-job', ['uses' => 'Admin\AdminController@assignRecruiterToJob', 'as' => 'employer.job.assign-recruiter-to-job']);

        Route::post('/employer/delete', ['uses' => 'Admin\AdminController@deleteEmployer', 'as' => 'admin.delete.employer']);
        Route::get('/employer/management', ['uses' => 'Admin\AdminController@employerManagement', 'as' => 'admin.employer.mgt']);
        Route::get('/employer/management/create', ['uses' => 'Admin\AdminController@employerManagementCreate', 'as' => 'admin.employer.mgt.create']);
        Route::post('/employer/management/create/save', ['uses' => 'Admin\AdminController@createEmployerAccount', 'as' => 'admin.employer.mgt.save']);
        Route::post('/user/management/update', ['uses' => 'Admin\AdminController@updateAvailability', 'as' => 'admin.user.mgt.update']);
        Route::get('/user/services', ['uses' => 'Admin\AdminController@businessServices', 'as' => 'admin.user.business.category.all']);
        Route::get('/user/service/category', ['uses' => 'Admin\AdminController@artisanServices', 'as' => 'admin.user.artisan.services']);
        Route::get('/user/business/category', ['uses' => 'Admin\AdminController@businessServices', 'as' => 'admin.user.business.category']);
        Route::get('/user/applicant', ['uses' => 'Admin\AdminController@allApplicant', 'as' => 'admin.user.business.applicant']);
        Route::get('/user/candidate/log', ['uses' => 'Admin\AdminController@candidateAssignLogs', 'as' => 'admin.application.assign-logs']);
        Route::get('/user/candidate/employed/{job_id}/{user_id}', ['uses' => 'Admin\AdminController@rejectCandidate', 'as' => 'admin.candidate.reject']);
        Route::get('/user/applicant/{i}', ['uses' => 'Admin\AdminController@allApplicants', 'as' => 'admin.user.business.applicants']);
        Route::get('/user/applicant/assigned/{i}', ['uses' => 'Admin\AdminController@assignedApplicants', 'as' => 'admin.user.assigned.applicants']);
        Route::get('/user/subscription', ['uses' => 'Admin\AdminController@subscriptions', 'as' => 'admin.user.subscriptions']);
        Route::get('/user/locations', ['uses' => 'Admin\AdminController@locations', 'as' => 'admin.user.locations']);
        Route::get('/user/locations/{id}', ['uses' => 'Admin\AdminController@getLocations', 'as' => 'admin.user.locations.get']);
        Route::get('/user/messages', ['uses' => 'Admin\AdminController@chatMessage', 'as' => 'admin.user.message']);
        Route::get('/employer/jobs/{identity}', ['uses' => 'Admin\AdminController@getEmployerJobs']);
        Route::get('/employer/chats/{identity}', ['uses' => 'Admin\AdminController@getEmployerChats']);
        Route::get('/employer/candidates/{identity}', ['uses' => 'Admin\AdminController@getJobCandidates']);
        Route::get('/user/messages/{id}', ['uses' => 'Admin\AdminController@chatMessage2', 'as' => 'admin.user.message2']);
        Route::get('/user/change-password', ['uses' => 'Admin\AdminController@changePassword', 'as' => 'admin.user.password']);
        Route::get('/user/profile', ['uses' => 'Admin\AdminController@profile', 'as' => 'admin.user.profile']);
        Route::post('/login', ['uses'=>'Admin\AdminController@postSignIn', 'as' => 'login.admin']);

        Route::get('/profile/photo/add', ['uses' => 'Admin\AdminController@getProfilePhoto', 'as' => 'admin.profile.photo']);
    });


    /**b
     * HOMEPAGE ROUTES
     */

//    Route::any('/', function (){
//        return \Illuminate\Support\Facades\Hash::make("Gracepassword@1");
//    });
    Route::any('/', ['uses' => 'Home\HomeController@getIndex', 'as' => 'index.home']);
    Route::get('/hire-now', ['uses' => 'Employer\EmployerController@hireNow'])->name("employer.hire");
    Route::post('/hire-now', ['uses' => 'Employer\EmployerController@postHireNow']);
    Route::any('/bank-transfer', ['uses' => 'Home\HomeController@bankTransfer']);
    Route::any('/free-plan-payment', ['uses' => 'Home\HomeController@freePlanPayment']);
    Route::any('/free-plan-completed', ['uses' => 'Home\HomeController@freePlanCompleted']);
    Route::any('/subscribe-to-free-plan/{id}', ['uses' => 'Home\HomeController@getFreePlan']);
    Route::any('/pay/{i}', ['uses' => 'Home\HomeController@getPayPage']);
//    Route::any('/make-payment', ['uses' => 'Home\CustomerPaymentController@makePayment']);
    Route::any('/generate-key', ['uses' => 'Home\HomeController@generateKey']);
    Route::get('/request-form', ['uses' => 'Home\HomeController@requestForm', 'as' => 'index.request.form']);
    Route::get('/work-abroad', ['uses' => 'Home\HomeController@workAbroad', 'as' => 'index.work-abroad']);
    Route::post('/request-forms', ['uses' => 'Home\HomeController@saveRequest', 'as' => 'index.request.forms']);
    Route::any('/find-work', ['uses' => 'Home\HomeController@getFindWork', 'as' => 'index.find-work']);
    Route::any('/find-workers', ['uses' => 'Home\HomeController@getFindWorkers', 'as' => 'index.find-workers']);
    Route::any('about', ['uses' => 'Home\HomeController@getAboutUs', 'as' => 'index.about']);
    Route::any('services', ['uses' => 'Home\HomeController@getServices']);
    Route::any('softskills/registration/jobberman', ['uses' => 'Home\HomeController@getJobbermanRegistration', 'as' => 'registration']);
    Route::any('contact-us', ['uses' => 'Home\HomeController@getContactus', 'as' => 'index.contact.us']);
    Route::any('faqs', ['uses' => 'Home\HomeController@getFaqs', 'as' => 'index.faqs.us']);
    Route::any('contact-us-now', ['uses' => 'Home\HomeController@storeContactus', 'as' =>'contact.us.now']); /* this is post */
    Route::any('jobs', ['uses' => 'Home\HomeController@allJobs', 'as' => 'index.job.list']);
    Route::get('country/{country}', ['uses' => 'Home\HomeController@getStates', 'as' => 'index.job.list.state']);
    Route::get('states/{state}/city', ['uses' => 'Home\HomeController@getCities', 'as' => 'index.job.list.cities']);
    Route::any('services/all', ['uses' => 'Home\HomeController@allServices', 'as' => 'index.services.list']);
    Route::any('search-result', ['uses' => 'Home\HomeController@getSearchResult', 'as' =>'search.now']);
    Route::any('pricing', ['uses' => 'Home\HomeController@getpricing', 'as' => 'index.pricing']);
    Route::any('verify-payment', ['uses' => 'Home\HomeController@verifyPayment']);

    Route::get('staffing/solutions', ['uses' => 'Home\HomeController@getBlueCollarStaffing', 'as' => 'index.staffing']);
    Route::get('staffing/solutions/employer', ['uses' => 'Home\HomeController@getEmployerForm', 'as' => 'index.staffing.employer']);

    Route::post('staffing/solutions/employer/step-2', ['uses' => 'Home\HomeController@getEmployerStep2Form', 'as' => 'index.staffing.employer.step-two']);

//    Route::post('staffing/solutions/employer/save', ['uses' => 'Home\HomeController@saveEmployerForm', 'as' => 'index.staffing.save']);
    Route::any('/employer/save', ['uses' => 'Home\HomeController@saveEmployerForm', 'as' => 'index.staffing.save']);
    Route::get('staffing/solutions/job/application', ['uses' => 'Home\HomeController@getJobApplicationForm', 'as' => 'index.staffing.job']);
    Route::post('staffing/solutions/job/application/save', ['uses' => 'Home\HomeController@saveJobApplication', 'as' => 'index.staffing.job.save']);

    Route::get('register/password/{identity}', ['uses' => 'Home\HomeController@showPassword']);
    Route::post('register/update-password', ['uses' => 'Home\HomeController@updatePassword', 'as' => 'home.update-password']);
    Route::get('register/artisan', ['uses' => 'Home\HomeController@registerAsArtisan', 'as' => 'index.register.artisan']);
    Route::get('register/artisan/{referralCode}', ['uses' => 'Home\HomeController@registerAsArtisanByReferral']);
    Route::post('register/artisan/step/one/save', ['uses' => 'Home\HomeController@registerAsArtisan2', 'as' => 'index.register.artisan.one']);
//    Route::post('register/artisan/step/two/save', ['uses' => 'Home\HomeController@saveArtisan', 'as' => 'index.register.artisan.two']);

    Route::any('account/login', ['uses' => 'Home\HomeController@getLogin', 'as' =>'login.log']);
    Route::get('account/login',  ['uses' => 'Home\HomeController@getLogin', 'as' =>'login']);
    Route::get('account/employer/login',  ['uses' => 'Home\HomeController@getEmployerLogin', 'as' =>'employer.login']);
    Route::post('account/login/now', ['uses' => 'Auth\AuthController@postSignIn', 'as' =>'login.in.user']);
    Route::get('account/logout', ['uses' => 'Auth\AuthController@getLogOut', 'as' =>'account.logout']);
    Route::get('account/password/reset', ['uses' => 'Auth\AuthController@forgetPassword', 'as' =>'account.forget.pass']);
    Route::post('account/forget-password',  ['uses' => 'Auth\AuthController@verifyingEmailAccountReset', 'as' =>'forget.password.reset']);
    Route::get('password/verify', ['uses' => 'Auth\AuthController@VerifyUserAccountPasswordResetView','as' => 'password.verify']);
    Route::post('password/verify/save', ['uses' => 'Auth\AuthController@VerifyUserAccountPasswordReset', 'as' =>'password.verify.save']);

    Route::any('terms-and-conditions', ['uses' => 'Home\HomeController@terms', 'as' =>'index.terms']);
    Route::any('tailoring', ['uses' => 'Home\HomeController@Tailoring', 'as' =>'index.tailoring']);


    Route::any('category/job/{url}', ['uses' => 'Home\HomeController@getCategoryJobs', 'as' => 'index.category.job.list']);
    Route::any('job/{url}', ['uses' => 'Home\HomeController@JobsByURL', 'as' => 'index.job.list.per']);
    Route::get('job/{url}/apply', ['uses' => 'Home\HomeController@getThisJobApplicationForm', 'as' => 'index.job.apply']);
    Route::post('job/{url}/apply/save', ['uses' => 'Home\HomeController@saveJobApplication', 'as' => 'index.job.apply.save']);
    Route::any('user/{url}', ['uses' => 'Home\HomeController@getUserDetails', 'as' => 'index.user.view']);
    Route::post('user/review/save', ['uses' => 'Home\HomeController@SubmitReviews', 'as' => 'index.user.review.save']);
    Route::post('user/contact/request', ['uses' => 'Home\HomeController@SubmitContactCandidate', 'as' => 'index.user.contact.request']);
    Route::post('user/contact/phone/request', ['uses' => 'Home\HomeController@SubmitContactPhoneCandidate', 'as' => 'index.user.contact.phone.request']);
    Route::post('/merge-skill-to-artisan', ['uses' => 'Home\HomeController@mergeSkillToArtisan', 'as' => 'index.user.merge-skill-to-artisan']);
    Route::post('/rate-artisan', ['uses' => 'Home\HomeController@rateArtisans', 'as' => 'index.user.rate-artisan-skill']);


    Route::get('verify-account',  ['uses' => 'Home\HomeController@getVerified', 'as' => 'reg.verify']);
    Route::get('verify-account/{slug}', ['uses' => 'Home\HomeController@getVerified', 'as' => 'reg.verify22']);
    Route::get('verify-account/{slug}/{slug2}',  ['uses' => 'Home\HomeController@VerifyUserAccount', 'as' => 'reg.verify.2']);
    Route::get('/survey-form',  ['uses' => 'Home\HomeController@getSurveyForm']);
    Route::post('/survey-form',  ['uses' => 'Home\HomeController@saveSurvey']);


    Route::any('categories/{i}',  ['uses' => 'Home\HomeController@getArtisanSkills']);
    Route::post('search-artisan-by-category/{i}',  ['uses' => 'Home\HomeController@allJobs']);
    Route::get('search-jobs-by-skills/{i}',  ['uses' => 'Home\HomeController@allJobs']);
    Route::get('search-jobs-by-location/{i}',  ['uses' => 'Home\HomeController@allJobs']);
//    Route::get('search-artisan-by-category/{i}',  ['uses' => 'Home\HomeController@searchArtisanByCategory']);
    Route::get('/tailors',  ['uses' => 'Home\HomeController@tailors']);
    Route::get('/cleaners',  ['uses' => 'Home\HomeController@cleaners']);
    Route::get('/electricians',  ['uses' => 'Home\HomeController@electricians']);
    Route::get('/generator-technicians',  ['uses' => 'Home\HomeController@generatorTechnicians']);
    Route::get('/painters',  ['uses' => 'Home\HomeController@painters']);
    Route::get('/plumbers',  ['uses' => 'Home\HomeController@plumbers']);
    Route::get('/health-care-workers',  ['uses' => 'Home\HomeController@healthCareWorkers']);
    Route::get('/privacy-policy',  ['uses' => 'Home\HomeController@privacyPolicy']);
    Route::get('/chefs-and-cooks',  ['uses' => 'Home\HomeController@chefs_and_cooks']);
    Route::get('/teachers',  ['uses' => 'Home\HomeController@teachers']);
    Route::get('/factory-workers',  ['uses' => 'Home\HomeController@factoryWorkers']);
    Route::get('/construction-workers',  ['uses' => 'Home\HomeController@constructionWorkers']);
    Route::get('/drivers',  ['uses' => 'Home\HomeController@drivers']);
    Route::get('/salary',  ['uses' => 'Employer\EmployerController@separate_salary']);
    Route::get('/partnership',  ['uses' => 'Home\HomeController@partnership'])->name("index.partnership");
    Route::get('/account/delete/request', ['uses' => 'Home\HomeController@requestAccountDelete', 'as' => 'admin.account-delete']);
    Route::post('/account/delete/request', ['uses' => 'Home\HomeController@saveDeleteRequest', 'as' => 'account.request.delete']);
    Route::get('/request-me', ['uses' => 'Home\HomeController@requestMe', 'as' => 'home.request.candidate']);
    Route::get('/request-save', ['uses' => 'Home\HomeController@requestSave', 'as' => 'request.save']);
    Route::any('/job-service-policy', ['uses' => 'Home\HomeController@jobServicePolicy'])->name("employers.job-service-policy");
    Route::any('/verify-code', ['uses' => 'Home\HomeController@verifyCode'])->name("registration.verify-code");
    Route::post('/submit-verification-Code', ['uses' => 'Home\HomeController@submitVerificationCode'])->name("registration.submit-verification-code");


    Route::get('/docs/api-docs.json', function () {
        $path = storage_path('api-docs/api-docs.json');

        if (!File::exists($path)) {
            abort(404, 'API Docs JSON not found.');
        }

        return new Illuminate\Http\Response(Illuminate\Support\Facades\File::get($path), 200, [
            'Content-Type' => 'application/json',
        ]);
    });
});
