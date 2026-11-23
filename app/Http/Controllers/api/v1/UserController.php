<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Requests\V1\StoreUserRequest;
use App\Http\Requests\V1\UpdateUserRequest;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Resources\BaseCollection;
use App\Http\Resources\UserCollection;
use App\Http\Resources\UserResource;
use App\Traits\ApiResponses;
use App\QueryActions\UsersQueryAction;
use App\Services\PaginationService;
use App\Services\UserAbilitiesService;
use Illuminate\Http\JsonResponse;
use \Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use ApiResponses;
    public function index()
    {
        $userQueryAction = app(UsersQueryAction::class);
        $responseData = new BaseCollection(User::select('id', 'name', 'email', 'is_manager')
        ->defaultQueryAction($userQueryAction)->paginate(PaginationService::generatePerPageNumber(2)), UserResource::class);


        return $this -> success("success", $responseData, 200);


        // $users = User::select('id', 'name')->get();
        // if(ResourcesHelperFacade::includes('tickets')){
        //     $users->load('tickets:id,title,user_id');
        // }
        // return $this -> success('users', UserResource::collection($users), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $validated = $request -> validated();

        $user = User::create($validated['data']['attributes']);

        $tokenText = $user -> createToken("token for ".$validated['data']['attributes']['email'], UserAbilitiesService::getAbilities($user)) -> plainTextToken;

        
        
        event(new Registered($user));
        
        return $this -> success("created", [
            "user" => new UserResource($user),
            "token" => $tokenText,
        ], 201);

        // try{
        //     $user = User::create($validated['data']['attributes']);
        //     return $this -> success("created", new UserResource($user), 201);
        // }catch(Exception $error){
        //     return $this -> error($error -> getMessage(), 409);
        // }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $userID): JsonResponse
    {
        // $user = User::select('id', 'email')->findOrFail($userID);

        // if(ResourcesHelperFacade::includes('tickets')){
        //     $user->load('tickets:id,title,user_id');
        // }

        // return $this->success('success', new UserResource($user), 200);
    
        
        // try{
        //     $userQueryAction = app(UsersQueryAction::class);
        //     return $this -> success("success", new UserResource(User::select('id', 'name', 'email', 'created_at')->defaultQueryAction($userQueryAction)->findOrFail($userID)), 200);
        // }catch(ModelNotFoundException $error){
        //     return $this -> error($error -> getMessage(), 404);
        // }catch(Exception $error){
        //     return $this -> error($error -> getMessage(), 500);
        // }


        // <<<<<<  same same but different  >>>>>>


        $callback = function () use ($userID){
            $userQueryAction = app(UsersQueryAction::class);
            return $this -> success("success", new UserResource(User::select('id', 'name', 'email', 'created_at', 'email_verified_at')->defaultQueryAction($userQueryAction)->findOrFail($userID)), 200);
        };
        
        return $this -> basicTryCatch($callback);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request -> validated();

        $user -> update($validated['data']['attributes']);

        return $this -> success("success", null, 204);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $userID)
    {

        $callback = function () use ($userID){
            $user = User::findOrFail($userID);
            $user -> delete();
            return $this -> success("success", null, 200);
        };

        return $this -> basicTryCatch($callback);
    }
}
