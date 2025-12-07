<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Broadcast;


Broadcast::routes(['middleware' => ['auth:sanctum']]);

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
##############################################
Route::get('generate-cred', function () {
    dd(config('database.connections.mysql'));
});



Route::get('generate-docs', function () {
    $output = [];

    Artisan::call('optimize:clear');
    $output['optimize:clear'] = Artisan::output();

    Artisan::call('storage:link');
    $output['storage:link'] = Artisan::output();

    Artisan::call('route:clear');
    $output['route:clear'] = Artisan::output();

    Artisan::call('route:cache');
    $output['route:cache'] = Artisan::output();

    Artisan::call('l5-swagger:generate');
    $output['l5-swagger:generate'] = Artisan::output();

    // Uncomment if needed
    // Artisan::call('migrate');
    // $output['migrate'] = Artisan::output();

    dd($output);
});

Route::get('/generate-employer-job', function () {
    $utils = new \App\Helpers\Utils();
    $employer = \App\Models\EmployerJobs::all();
    foreach ($employer as $item) {
        $invoice =  \App\Models\EmployerJobs::where("id", $item->id)->update([
            "identity" => \App\Helpers\CommonHelpers::generateCramp('user')
        ]);
    }
});

##################################################################################################################

Route::group(['prefix' => '/v1/'], function () {
    Route::get('/check-email', ['App\Http\Controllers\Mobile\CommonControllers', 'checkEmail']);
    Route::get('/check-phone', ['App\Http\Controllers\Mobile\CommonControllers', 'checkPhone']);
    Route::post('/resend-code', ['App\Http\Controllers\Mobile\Auth\AuthController', 'resendCode']);

//    Route::get('/get-recruiters', ['App\Http\Controllers\CandidateController', 'getRecruiters']);
//    Route::post('/assign-recruiter-to-job', ['App\Http\Controllers\CandidateController', 'assignRecruiterToJob']);
    Route::get('/notifications', ['App\Http\Controllers\Mobile\CandidateController', 'notification']);
    Route::get('/get-employer-feed-back', ['App\Http\Controllers\Mobile\CandidateController', 'getFeedback']);

    Route::post('/verify-payment-1', ['App\Http\Controllers\Mobile\Auth\AuthController', 'verifyPayment1']);
    Route::post('/verify-payment-2', ['App\Http\Controllers\Mobile\Auth\AuthController', 'verifyPayment2']);
    Route::get('/generate-cred', ['App\Http\Controllers\Mobile\CommonControllers', 'generateCred']);
    Route::get('/get-emails', ['App\Http\Controllers\Mobile\CommonControllers', 'getEmails']);
    Route::post('/confirm-payment-1', ['App\Http\Controllers\Mobile\CommonControllers', 'confirmPayment1']);
    Route::post('/confirm-payment-2', ['App\Http\Controllers\Mobile\CommonControllers', 'confirmPayment2']);
    Route::get('/countries', ['App\Http\Controllers\Mobile\CommonControllers', 'getCountries']);
    Route::get('/featured-candidates', ['App\Http\Controllers\Mobile\CommonControllers', 'featuredCandidates']);
    Route::get('/featured-jobs', ['App\Http\Controllers\Mobile\CommonControllers', 'featuredJobs']);
    Route::get('/countries/states', ['App\Http\Controllers\Mobile\CommonControllers', 'getStatesByCountry']);
//    Route::get('/categories-with-jobs', ['uses' => 'App\Http\Controllers\CommonControllers@getCategoriesWithJobs']);
    Route::post('/verify-employer', ['App\Http\Controllers\Mobile\Auth\AuthController', 'verifyEmployer']);
    Route::post('/login', ['App\Http\Controllers\Mobile\Auth\AuthController', 'logins']);
    Route::post('/search/jobs', ['App\Http\Controllers\Mobile\EmployerController', 'searchJobs']);
    Route::get('/categories/skills', ['App\Http\Controllers\Mobile\CommonControllers', 'getSkills']);
    Route::get('/categories', ['App\Http\Controllers\Mobile\CommonControllers', 'getCategories']);
    Route::post('/job-details', ['App\Http\Controllers\Mobile\CommonControllers', 'ViewJobDescription']);
    Route::post('/forget-password', ['uses' => 'App\Http\Controllers\Mobile\CommonControllers@forgetPassword']);
    Route::post('/reset-password', ['uses' => 'App\Http\Controllers\Mobile\CommonControllers@resetPassword']);
    Route::post('/verify-code', ['uses' => 'App\Http\Controllers\Mobile\CommonControllers@verifyCode']);
    Route::post('/verify-password-reset-code', ['uses' => 'App\Http\Controllers\Mobile\CommonControllers@verifyPasswordResetCode']);
    Route::post('/categories-with-jobs', ['App\Http\Controllers\Mobile\CommonControllers', 'getAllJobsWithCategory']);
    Route::get('/get-all-jobs', ['App\Http\Controllers\Mobile\CommonControllers', 'getAllJobs']);
    Route::post('/assign-applicants', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@approveCandidate']);
    Route::get('/change-password', ['uses' => 'App\Http\Controllers\Mobile\CommonControllers@changePassword']);

    Route::group(['middleware' => ['auth:sanctum']], function () {
        Route::patch('/update-password', ['uses' => 'App\Http\Controllers\Mobile\CommonControllers@updatePassword']);
        Route::post('/refresh-token', ['uses' => 'App\Http\Controllers\Mobile\Auth\AuthController@refreshToken']);
        Route::get('/chat', ['uses' => 'App\Http\Controllers\Mobile\ChatConroller@index']);
        Route::get('/chat/{i}', ['uses' => 'App\Http\Controllers\Mobile\ChatConroller@show']);
        Route::post('/chat/create', ['uses' => 'App\Http\Controllers\Mobile\ChatConroller@store']);
        Route::get('/chat/private/messages', ['uses' => 'App\Http\Controllers\Mobile\ChatMessageController@index']);
        Route::post('/chat/message/create', ['uses' => 'App\Http\Controllers\Mobile\ChatMessageController@store']);
        Route::post('/chat/delivered', ['uses' => 'App\Http\Controllers\Mobile\ChatMessageController@messageDelivered']);
        Route::post('/chat/marked-as-seen', ['uses' => 'App\Http\Controllers\Mobile\ChatMessageController@markedAsSeen']);

    });


    Route::group(['prefix' => '/employer/'], function () {
        Route::post('/signup', ['App\Http\Controllers\Mobile\Auth\AuthController', 'registerEmployer']);
        Route::get('/verify-account/{i}/{j}', ['App\Http\Controllers\Mobile\Auth\AuthController', 'verifyUserAccount']);
        Route::post('/post-job-without-login', ['App\Http\Controllers\Mobile\EmployerController', 'postJobWithoutLogin']);
        Route::get('/candidates', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@candidates']);
        Route::post('/candidate/search', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@searchCandidates']);
        Route::post('/hire-me', ['App\Http\Controllers\Mobile\EmployerController', 'hireMe']);
        Route::group(['middleware' => ['auth:sanctum']], function () {
            Route::get('/candidates/chat', ['uses' => 'App\Http\Controllers\Mobile\CommonControllers@getCandidates']);
            Route::get('/profile', ['uses' => 'App\Http\Controllers\Mobile\CommonControllers@getEmployerProfile']);
            Route::get('/assigned-applicants', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@assignedCandidates']);
            Route::get('/dashboard', ['App\Http\Controllers\Mobile\EmployerController', 'dashboard']);
            Route::post('/applicants', ['App\Http\Controllers\Mobile\EmployerController', 'allApplicants']);
            Route::get('/get-all-jobs', ['App\Http\Controllers\Mobile\EmployerController', 'getAllJobs']);
            Route::post('/update-profile', ['App\Http\Controllers\Mobile\EmployerController', 'updateProfile']);
            Route::post('/bank-payment', ['App\Http\Controllers\Mobile\EmployerController', 'submitBankTransfer']);
            Route::post('/card-payment', ['App\Http\Controllers\Mobile\EmployerController', 'cardPayment']);
            Route::post('/post-a-job', ['App\Http\Controllers\Mobile\EmployerController', 'PostAJob']);
            Route::any('verify-payment', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@verifyPayment']);
            Route::post('/accept-candidate', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@acceptCandidate']);
            Route::post('/reject-candidate-without-interview', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@rejectCandidateWithoutInterview']);
            Route::post('/reject-candidate', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@rejectCandidate']);
            Route::post('/get-job-details', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@getJob']);
            Route::post('/update-jobs', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@updateJob']);
            Route::post('/get-jobs-details', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@getJobDetails']);
            Route::post('/rate-candidate', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@rateCandidate']);
            Route::post('/get-user-tech-skill', ['uses' => 'App\Http\Controllers\Mobile\EmployerController@getUserTechSkills']);
            Route::post('/generate-invoice', ['App\Http\Controllers\Mobile\EmployerController', 'generateInvoice']);
            Route::post('candidate/technical-skills', ['App\Http\Controllers\Mobile\EmployerController', 'technicalSkills']);
            Route::get('invoice', ['App\Http\Controllers\Mobile\EmployerController', 'invoice']);
            Route::get('get-invoices', ['App\Http\Controllers\Mobile\EmployerController', 'invoices']);
            Route::get('payments', ['App\Http\Controllers\Mobile\EmployerController', 'payments']);
            Route::post('get-no-of-candidates', ['App\Http\Controllers\Mobile\EmployerController', 'getNumberOfCandidates']);

        });
    });

    Route::group(['prefix' => '/candidate/'], function () {
        Route::post('/signup', ['App\Http\Controllers\Mobile\Auth\AuthController', 'registerCandidate']);
        Route::post('get-profile', ['App\Http\Controllers\Mobile\CandidateController', 'getProfiles']);
        Route::group(['middleware' => ['auth:sanctum']], function () {
            Route::post('/upload-work-photos', ['App\Http\Controllers\Mobile\CandidateController', 'uploadPhotos']);
            Route::get('/profile/work-photos', ['App\Http\Controllers\Mobile\CandidateController', 'getWorkPhotos']);
            Route::post('/upload-id-card', ['App\Http\Controllers\Mobile\CandidateController', 'uploadIDCard']);
            Route::post('/delete/work-photos', ['App\Http\Controllers\Mobile\CandidateController', 'deletePhoto']);
            Route::post('/delete/id-card', ['App\Http\Controllers\Mobile\CandidateController', 'deleteIDCard']);
            Route::post('/profile/work-photos', ['App\Http\Controllers\Mobile\CandidateController', 'workPhotos']);
            Route::post('/get-all-jobs', ['App\Http\Controllers\Mobile\CandidateController', 'getAllJobs']);
            Route::get('/dashboard', ['App\Http\Controllers\Mobile\CandidateController', 'dashboard']);
            Route::post('/applied-jobs', ['App\Http\Controllers\Mobile\CandidateController', 'appliedJobs']);
            Route::get('/jobs-for-you', ['App\Http\Controllers\Mobile\CandidateController', 'jobsForYou']);
            Route::post('/profile/education/add', ['App\Http\Controllers\Mobile\CandidateController', 'addNewEducation']);
            Route::post('/profile/education/delete', ['App\Http\Controllers\Mobile\CandidateController', 'deleteEducation']);
            Route::post('/profile/education/update', ['App\Http\Controllers\Mobile\CandidateController', 'updateEducation']);
            Route::get('/profile/education', ['App\Http\Controllers\Mobile\CandidateController', 'getEducation']);
            Route::post('/profile/awards/add', ['App\Http\Controllers\Mobile\CandidateController', 'addNewAward']);
            Route::get('profile/awards', ['App\Http\Controllers\Mobile\CandidateController', 'getAwards']);
            Route::post('profile/award/update', ['App\Http\Controllers\Mobile\CandidateController', 'updateAwards']);
            Route::post('profile/awards/delete', ['App\Http\Controllers\Mobile\CandidateController', 'deleteAwards']);
            Route::post('/profile/experience/add', ['App\Http\Controllers\Mobile\CandidateController', 'addNewExperience']);
            Route::post('/profile/experience/update', ['App\Http\Controllers\Mobile\CandidateController', 'updateExperience']);
            Route::get('/profile/experience', ['App\Http\Controllers\Mobile\CandidateController', 'getExperience']);
            Route::post('/profile/experience/delete', ['App\Http\Controllers\Mobile\CandidateController', 'deleteExperience']);
            Route::post('/job/apply', ['App\Http\Controllers\Mobile\CandidateController', 'saveApplication']);
            Route::post('update-profile', ['App\Http\Controllers\Mobile\CandidateController', 'updateProfile']);
            Route::get('jobs/applied', ['App\Http\Controllers\Mobile\CandidateController', 'appliedJobs']);
            Route::get('profile', ['App\Http\Controllers\Mobile\CommonControllers', 'getCandidateProfile']);
        });
    });

});
