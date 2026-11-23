<?php

namespace App\Http\Controllers\api\v1;

use App\Models\Ticket;
use App\Traits\ApiResponses;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Resources\TicketResource;
use App\Http\Requests\V1\StoreTicketRequest;
use App\Http\Requests\V1\updateTicketRequest;
use App\Models\User;
use App\QueryActions\TicketsQueryAction;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\BaseController;
use App\Http\Resources\BaseCollection;
use App\Policies\V1\TicketPolicy;
use App\Services\PaginationService;

class TicketController extends BaseController
{
    use ApiResponses;

    protected $policyClass = TicketPolicy::class;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        // TicketsQueryAction $ticketsQueryAction



        // $tickets = Ticket::select('id', 'user_id', 'title')->get();
        
        // if(ResourcesHelperFacade::includes('user')){
        //     $tickets->load('user:id,email');
        //     // $tickets->load('user');

        // }

        // return $this->success("success", TicketResource::collection($tickets), 200);


        // meore varianti <><><> iketesi <><><><>


        // $ticketsQueryAction = app(TicketsQueryAction::class, [ // app method is a shortcut helper of the servicere container. it resolves the indicated class, with features that it resolves dependency injections and also can pass custom data in the constructor
        //     "relationAndFieldsMap" => [
        //         "user" => "user:id,name,email"
        //     ],
        //     "availableSortsMap" => [
        //         "status" => "status",
        //         "title" => "title",
        //         "createdAt" => "created_at",
        //     ]
        // ]);

        Gate::authorize("viewAny", Ticket::class);


        $ticketsQueryAction = app(TicketsQueryAction::class);
        $responseData = new BaseCollection(Ticket::select("id", "title", "status", "user_id")
        ->defaultQueryAction($ticketsQueryAction)->paginate(PaginationService::generatePerPageNumber(3)), TicketResource::class);

        return $this->success("success", $responseData, 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTicketRequest $request): JsonResponse
    {
        Gate::authorize("create", Ticket::class);

        $validated = $request -> validated();

        $ticket = Ticket::create($validated['data']['attributes']);

        return $this -> success("created", new TicketResource($ticket), 201);

        // try{
        //     $ticket =  $user -> tickets() -> create($validated['data']['attributes']);

        //     return $this -> success("created", new TicketResource($ticket), 201);

        // }catch(ModelNotFoundException $error){
        //     return $this -> error($error->getMessage(), 404);
        // }

    }

    /**
     * Display the specified resource.
     */
    public function show(int $ticketID): JsonResponse
    {

        // $ticket = Ticket::select('id', 'user_id', 'title', 'status')->findOrFail($ticketID);

        // if(ResourcesHelperFacade::includes('user')){
        //     $ticket->load('user:id,email');
        // }

        // return $this->success("success", new TicketResource($ticket));


        // meore varianti <><><> uketesi <><><><>


        $ticketsQueryAction = app(TicketsQueryAction::class);
        $ticket = Ticket::select('id', 'user_id', 'title', 'status', 'description')->defaultQueryAction($ticketsQueryAction)->findOrFail($ticketID);
        Gate::authorize("view", $ticket);
        return $this -> success("success", new TicketResource($ticket), 200);
        
        $callback = function () use ($ticketID){
        };

        return $this -> basicTryCatch($callback);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateTicketRequest $request, Ticket $ticket): JsonResponse
    {
        Gate::authorize("update", $ticket);


        $validated = $request -> validated();
        $ticket -> update($validated['data']['attributes']);

        return $this -> success("updated", null, 204);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket): JsonResponse
    {
        Gate::authorize("delete", $ticket);
        $ticket->delete();
        return $this -> success("success", null, 200);
    }
}
