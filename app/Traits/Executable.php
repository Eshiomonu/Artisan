<?php

namespace App\Traits;

use App\Helpers\CommonHelpers;
use App\Mail\NotifyAdminClientRegistration;
use App\Mail\WelcomeToArtisanOga;
use App\Models\ArtisanServices;
use App\Models\EmployerJobs;
use App\Models\EmployerRequest;
use App\Models\States;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use PHPMailer\PHPMailer\Exception;
use Symfony\Component\HttpFoundation\IpUtils;
use WPForms\Logger\Log;

trait Executable
{


    public function createEmployerAccount($request){

        \Illuminate\Support\Facades\Log::info("####### Validating input ######");
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string',
            'phone' => 'required',
        ]);

        if ($validator->fails()) {
            \Illuminate\Support\Facades\Log::info("####### Input Failed ######");
            return redirect()->back()->withErrors($validator)->withInput();
        }


        $identity = CommonHelpers::generateCramp("user");
        $verifycode = CommonHelpers::code_ref(6);

        $post = new User();
        $post->role = "Employer";
        $post->full_name = $request->fullname;
        $post->email = $request->email;
        $post->password = bcrypt($request->password);
        $post->phone = $request->phone;
        $post->business_name = $request->office_title;
        $post->country = $request->country;
        $post->state = $request->states;
        $post->city =  $request->city;
        $post->company_name =  $request->company_name;
        $post->is_admin = 2;
        $post->identity  = $identity;
        $post->status = 0;
        $post->verify_code   = $verifycode;
        $post->profile_image   = $request->logo;
        $post->save();

        $details    =   [
            'name'=> $request->fullname,
            'email'=> $request->email,
            'phone'=> $request->phone,
            'link' => url('verify-account/'.$identity.'/'.$verifycode)
        ];

        Mail::to($request->email)->send(new WelcomeToArtisanOga($details));

        Mail::to("artisanogaltd@gmail.com")->send(new NotifyAdminClientRegistration($details));

        if($post->id) {
            return redirect()->route('login.log')->with('response', 'A confirmation email with a verification link has been sent to your inbox. Please click the link to activate your account.');
        }else {
            return back()->withInput()->with('response', 'an error occurred');
        }
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function createArtisanServices(Request $request): RedirectResponse
    {

        $post = new ArtisanServices();
        $post->user_id = Auth::user()->id ?? null;
        $post->title = $request->service_title;
        $post->full_name =  Auth::user()->full_name ?? null;
        $post->business_category = $request->business_category;
        $post->phone = Auth::user()->phone ?? null;
        $post->email =Auth::user()->email ?? null;
        $post->experience = $request->experience ?? null;
        $post->cost = $request->cost;
        $post->per_service = $request->per_service ?? null;
        $post->street_address = Auth::user()->location_address ?? null;
        $post->city = Auth::user()->city ?? null;
        $post->service_description = $request->service_description;
        $post->save();

        if ($post->id) {
            return back()->withInput()->with('response', 'Service added successfully');
        } else {
            return back()->withInput()->with('response', 'an error occurred');
        }

    }

    public function updateArtisanServices(Request $request): RedirectResponse
    {

        $post = ArtisanServices::find($request->id);
        $post->title = $request->service_title;
        $post->business_category = $request->business_category;
        $post->experience = $request->experience ?? null;
        $post->cost = $request->cost;
        $post->per_service = $request->per_service ?? null;
        $post->service_description = $request->service_description;
        $post->update();

        if ($post->id) {
            return back()->withInput()->with('response', 'Service added successfully');
        } else {
            return back()->withInput()->with('response', 'an error occurred');
        }

    }


    public function UpdateProfilePhoto(Request $request) {

        $id = Auth::user()->id;

        if ($request->home) {
            $image = $request->file('picture');
            $filename = time().".".$image->getClientOriginalExtension();
            // Create directory if it does not exist
            if(!is_dir("profile/photo/". Auth::user()->id ."/")) {
                $path = "profile/photo/". Auth::user()->id ."/";
                File::makeDirectory(public_path().'/'.$path,0777,true);
            }

            $location = public_path('profile/photo/'. Auth::user()->id .'/');
            $image->move($location, $filename);
        }else {
            return back()->withInput()->with('response','Please Attach a profile photo');
        }
        // update account information
        $post = User::find($id);
        $post->profile_image = $filename;
        $post->save();

        return redirect()->route('gateway.redirect');


    }

}
