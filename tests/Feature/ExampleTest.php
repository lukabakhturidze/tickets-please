<?php

use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;

test('UnAuth access users', function () {
    $response = $this->withHeaders([
        'Accept' => 'application/json', 
    ])->get('/api_v1/users');

    $response->assertStatus(401);

});
test('Auth access users', function () {
    $user = User::factory()->create();


    $response = $this->withHeaders([
        'Accept' => 'application/json',
    ])->actingAs($user, 'sanctum')->get('/api_v1/users');


    // $response -> assertStatus(200) -> assertJsonStructure([
    //     "data" => [
    //         "data" => [
    //             "*" => [
    //                 "id",
    //                 "name",
    //                 "email",
    //                 "is_manager",
    //             ]
    //         ]
    //     ]
    // ]);



    // $response
    // ->assertStatus(200)
    // ->assertJson(function (AssertableJson $json) {
    //     $json
    //         ->hasAll(['data', 'message', 'status'])
    //         ->has('data.data', 1) // one user
    //         ->has('data.meta', function (AssertableJson $metaJson) {
    //             $metaJson->hasAll([
    //                 'total',
    //                 'from',
    //                 'to',
    //                 'page',
    //                 'count',
    //             ]);
    //         });
    // });


    $response->assertStatus(200) -> assertJson(function (AssertableJson $json) {
        $json -> hasAll(['data', 'message', 'status'])
            ->has('data.data', 1)
            -> has('data.meta', function (AssertableJson $metaJson){
                $metaJson -> hasAll([
                    "total",
                    "from",
                    "to",
                    "page",
                    "count"
                ]);
            }) 
            -> whereType("data.data", ['array'])
            -> has("data.data", function (AssertableJson $dataJson){
                $dataJson -> each(function (AssertableJson $dataEachJson){
                    $dataEachJson -> hasAll(['id', 'name', 'email', 'is_manager']);
                });
            });
    }); 

    
});
test('Auth store user', function (){
    $user = User::factory()->create();

    $response = $this -> withHeaders([
            "Accept" => "application/json",
        ]) 
        -> actingAs($user) 
        -> post('/api_v1/users', [
        "data" => [
            "attributes" => [
                "name" => "luka",
                "email" => "luka@gmail.com",
                "password" => "Password1",
            ]
        ]
    ]);

    $response -> assertCreated();

});

test('Auth show user', function (){
    $user = User::factory()->create();

    $response = $this -> withHeaders([
            "Accept" => "application/json",
        ])
        -> actingAs($user)
        -> get('api_v1/users/'.$user->id.'?includes[]=tickets');



    $response -> assertJson(function (AssertableJson $json){
        $json -> hasAll(['message', 'data', 'status'])
            -> has('data', function (AssertableJson $dataJson){
                $dataJson -> hasAll(['type', 'id'])
                    -> whereType('id', 'integer')
                    -> etc();
            })->etc();
    });

});
