<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Traits\ResponseCode;
use Illuminate\Http\Request;

class ApiController extends Controller
{

    use ResponseCode;

    public function Welcome(){

        return $this->sendSuccess(null,"sucesss");
    }



    public function ForgetPassword(Request $request) {

        try{
            $result =  $this->requestForgetPassword($request);
            return $result;
        } catch (\Exception $exception) {
            // logger(stringOf($exception));

            return AppBaseController::sendError($exception->getMessage());
        }

    }


    public function register(UserRequest $request) {

        try{
            $result =  $this->requestUsers($request);
            return $result;
        } catch (\Exception $exception) {
            //logger(stringOf($exception));

            return AppBaseController::sendError($exception->getMessage());
        }

    }


}
