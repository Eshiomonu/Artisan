<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\CommonHelpers;
use App\Http\Controllers\Controller;
use App\Mail\ResetYourPassword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function postSignIn(Request $request){

        $options = $request->options;
        $check_instance = CommonHelpers::valid_email($options);
        $check_instance_phone = CommonHelpers::validate_phone_number($options);

        if($check_instance){
            $case = 0;
        }elseif($check_instance_phone) {
            $case = 1;
        }else{

            return redirect()->back()->with('response','invalid data');
        }

        switch($case) {
            case 0:
                if(auth::attempt([
                    'email'=>$request->input('options'),
                    'password'=>$request->input('password')
                ])){
                    if( Auth::user()){
                        if (Auth::user()->is_verified == 0 && Auth::user()->role == "Artisan")
                            return back()->withInput()->with('error', "Account not verified");
                        if (Auth::user()->archive == 1)
                            return back()->withInput()->with('error', "Your account has been deactivated");
                        if (Auth::user()->block == 1)
                            return back()->withInput()->with('error', "Your account has been suspended.");
                        if(Auth::user()->status  == 0  && Auth::user()->is_admin  == 2) {
                            Auth::logout();
                            return back()->withInput()->with('error', "Please verify your account.");
                        }
                        if(Auth::user()->is_admin  == 1 || Auth::user()->is_admin  == 4) {
                            return redirect()->route('admin.home');
                        }elseif(Auth::user()->is_admin  == 0) {
                            return redirect()->route('user.home');
                        }elseif(Auth::user()->is_admin  == 2 && Auth::user()->status  == 1) {
                            return redirect()->route('employer.job');
                        }elseif(Auth::user()->is_admin  == 5) {
                            return redirect()->route('agent.dashboard');
                        }elseif(Auth::user()->is_admin  == 10) {
                            return redirect('/api/documentation');
                        }else {
                            return back()->withInput()->with('error', "Unauthorized Access.");
                        }

                    }
                    return back()->withInput()->with('error', "Email Or Password didn't match");
                }
                return back()->withInput()->with('error', "Email Or Password didn't match");
                break;
            case 1:
                if (auth::attempt([
                    'phone' => $request->input('options'),
                    'password' => $request->input('password'),
                ])) {

                    if (Auth::user()->block == 1)
                        return back()->withInput()->with('error', "Your account has been suspended.");
                    if (Auth::user()->archive == 1)
                        return back()->withInput()->with('error', "Account not found on our System");


                    if( Auth::user()){
//                        if(Auth::user()->status  == 0 ) {
//                            Auth::logout();
//                            return back()->withInput()->with('error', "Your account is currently under review and will be approved by admin within 24 hours.");
//                        }
                        if(Auth::user()->is_admin  == 1) {
                            return redirect()->route('admin.home');
                        }elseif(Auth::user()->is_admin  == 0  && Auth::user()->status  == 1) {
                            return redirect()->route('user.home');
                        }elseif(Auth::user()->is_admin  == 2  && Auth::user()->status  == 1) {
                            return redirect()->route('employer.home');
                        }elseif(Auth::user()->is_admin  == 5) {
                            return redirect()->route('agent.dashboard');
                        }else {
                            return back()->withInput()->with('error', "you are not allowed here!");
                        }
                    }
                }
                return back()->withInput()->with('responses', 'Phone or password is wrong.');
                break;
            default:
                $this->redirectTo = '/';
                return $this->redirectTo;
        }
    }

    public function getLogOut(){
        Auth::logout();
        return redirect()->route('index.home');
    }

    public function redirectDashboard()
    {
        $id = Auth::user()->id;
        $user_type = User::where('id', $id)->value('role');

        if ($user_type == 0) {
            return back()->withInput()->with('error', "Your account is currently under review and will be approved by admin within 24 hours.");
        } elseif ($user_type == "Admin") {
            return redirect()->route('admin.home');
        } elseif ($user_type == "Artisan") {
            return redirect()->route('user.home');
        } elseif ($user_type == "Employer") {
            return redirect()->route('employer.home');
        } else {
            return back()->withInput()->with('error', "you are not allowed here!");
        }


    }

    public function forgetPassword(){

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Forget Password");
        /** END OF SEO */

        $listed = [];
        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }
        return view('home.forget-password',$listed);
    }

    public function verifyingEmailAccountReset(Request $request){

        $email = $request->email;
        $check = User::where('email', $email)->get();
        if($check->count() >  0){

            $verifycode = CommonHelpers::code_ref(6);

            $post = User::find($check[0]->id);
            $post->verify_code  = $verifycode;
            $post->update();

            $details    =   [
                'name'=>$check[0]->firstname. ' '.$check[0]->lastname,
                'code' => $verifycode,
                'email'=>$request->email,
                'link' => url('password/verify?ref='.$check[0]->identity)
            ];

            Mail::to($request->email)->send(new ResetYourPassword($details));


            return back()->withInput()->with('responses','Verification link has been sent to your email');


        }else {
            return back()->withInput()->with('responses','Email address not found');
        }

    }

    public function VerifyUserAccountPasswordResetView(Request $request){

        /** SEO */
        $seo = CommonHelpers::seoTemplate("Reset Password");
        /** END OF SEO */
        $listed = [];

        if (App::environment('production')) {
            $listed = array_merge($listed,$seo);
        }


        if(!empty($request->ref)){
            $check = User::where('identity', $request->ref)->get();
            $identity = $request->ref;
            if($check->count() > 0){
                return view('home.new-password', $listed)->with("user_id", $identity);
            }
            else {
                return redirect('/account/login')->with('response','invalid code');
            }
        }else {
            return redirect('/account/login')->with('response','invalid');
        }

    }



    public function VerifyUserAccountPasswordReset(Request $request){

            $validator = $request->validate([
                'password' => 'required|string|min:6|confirmed',
            ]);

            $id = User::where("identity", $request->get("ref"))->value('id');


            if (!empty($id)) {
                $data = User::find($id);
                $data->password = Hash::make($request->password);
                $data->update();

                return redirect('/account/login')->with('response','Password Changed successfully');

            }else{
                return redirect('/account/login')->with('response','Incorrect link');

            }

    }


}
