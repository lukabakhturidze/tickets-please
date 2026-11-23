<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class EmailVerificationController extends Controller
{
    use ApiResponses;
    /**
     * Handle the incoming request.
     */
    public function verifyEmail(Request $request, int $id, string $hash)
    {   
        $user = User::findOrFail($id);


        if (! hash_equals((string) $user->getKey(), (string) $id)) {
            return false;
        }

        if (! hash_equals(sha1($user->getEmailForVerification()), (string) $hash)) {
            return false;
        }

        if(! URL::hasValidSignature($request)){
            return false;
        }

        if(!$user -> hasVerifiedEmail() && $user -> markEmailAsVerified()){
            event(new Verified($request -> user()));
        }

        return $this -> success("success", [
            "email" => "email verified"
        ], 200);

    }
    public function sendVerificationEmail(Request $request){
        
        if($request -> user() -> hasVerifiedEmail()){
            return $this -> success("already verified", null, 202);
        }

        $request -> user() -> sendEmailVerificationNotification();

        return $this -> success("success", [
            "email" => "email verification link sent"
        ], 200);
    }
}
