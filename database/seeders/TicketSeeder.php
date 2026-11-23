<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ticket::factory()->count(12)->for(User::factory()->state([
            "name" => "lukitto",
            "email" => "lukagaziaidze@gmail.com",
            "password" => "Lukanika123",
            "is_manager" => true,
        ]))->create();
    }
}
