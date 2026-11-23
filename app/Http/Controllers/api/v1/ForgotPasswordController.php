<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\sendPasswordResetLinkRequest;
use App\Http\Requests\V1\updatePasswordRequest;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    use ApiResponses;
    public function sendPasswordResetLink(sendPasswordResetLinkRequest $request){
        $validated = $request -> validated();

        $status = Password::sendResetLink($validated);

        return $status === Password::ResetLinkSent
            ? $this -> success("success", null, 204)
            : $this -> error("error", 400);
    }
    public function returnPasswordResetView(Request $request, string $token){
        return redirect()->away(config('app.frontend_base_url')."/reset-password/".$token."?email=".$request->query('email'));
    }

    public function updatePassword(updatePasswordRequest $request){
        $validated = $request -> validated();

        $status = Password::reset($validated, function (User $user, string $password){
            $user->forceFill([
                'password' => $password,
            ])->setRememberToken(Str::random(60));

            $user->save();
            event(new PasswordReset($user));

        });

        return $status === Password::PasswordReset
            ? $this -> success("success", null, 200)
            : $this -> error("unable to update the password", 400);

    }
}
