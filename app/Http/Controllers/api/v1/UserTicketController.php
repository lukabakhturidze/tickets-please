<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TicketResource;
use App\Models\User;
use App\QueryActions\TicketsQueryAction;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;

class UserTicketController extends Controller
{

    use ApiResponses;

    /**
     * Display a listing of the resource.
     */
    public function index(User $user)
    {
        $ticketQueryAction = app(TicketsQueryAction::class);

        return $this -> success("success", TicketResource::collection($user->tickets()->defaultQueryAction($ticketQueryAction)->get()), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
