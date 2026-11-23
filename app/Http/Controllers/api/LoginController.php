<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Services\UserAbilitiesService;
use App\Traits\ApiResponses;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use ApiResponses;
    public function login(LoginRequest $request): JsonResponse{
        $validated = $request->validated();
        
        if(!Auth::attempt($validated)){
            return $this->error("invalid credentials for ".$validated['email'], 401);
        }

        $authenticatedUser = User::where("email", $validated['email'])->first();
        $authTokenInstance = $authenticatedUser->createToken("token for ".$validated['email'], UserAbilitiesService::getAbilities($authenticatedUser));
        $authTokenPlainText = $authTokenInstance->plainTextToken;


        return $this -> success('authenticated.', [
            'token' => $authTokenPlainText,
        ], 200);
    }
    public function logout(Request $request): JsonResponse{
        $request->user()->currentAccessToken()->delete();

        return $this -> success('', null, 200);
    }
}

