<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Inquiry;
use App\Models\Administrator;
use App\Models\Agency;
use App\Models\InquiryAssignment;
use App\Models\InquiryProgress;
use App\Models\Notification;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //User::factory(10)->create();
        /*
        User::factory(10)->create();
        \App\Models\Administrator::factory(5)->create();
        \App\Models\Agency::factory(5)->create();
        \App\Models\Inquiry::factory()->count(20)->create();;
        \App\Models\InquiryAssignment::factory(20)->create();
        \App\Models\InquiryProgress::factory(30)->create();
        \App\Models\Notification::factory(20)->create();
        

        /*
        $user = User::factory()->create([
            'userID' => 12345, // Or any fixed ID you want
            'username' => 'targetuser',
            'email' => 'target@example.com',
        ]);
        */

        //seeder to create a user and related inquiries, assignments, progress logs, and notifications
        $userID = 1;
        $user = User::find($userID);
        if (!$user) {
            throw new \Exception("User with ID $userID not found.");
        }
        $inquiries = Inquiry::factory()->count(5)->create([
            'userID' => $user->userID,//put a specific user ID here
        ]);
        $admin = Administrator::factory()->create();
        $agencies = Agency::factory()->count(4)->create();

        foreach ($agencies as $agency) {
            // Create 5 inquiries per agency
            $inquiries = Inquiry::factory()->count(5)->create([
            'userID' => $user->userID,
            ]);

            foreach ($inquiries as $inquiry) {

                $assignment = InquiryAssignment::factory()->create([
                    'inquiryID' => $inquiry->inquiryID,
                    'adminID' => $admin->adminID,
                    'agencyID' => $agency->agencyID,
                    'assignmentStatus' => 'true',
                ]);

                // Step 4: Create inquiry progress
                InquiryProgress::factory()->create([
                    'inquiryID' => $inquiry->inquiryID,
                    'assignmentID' => $assignment->assignmentID,
                    'userID' => $user->userID,
                ]);

                // Step 5: Create notification
                Notification::factory()->create([
                    'assignmentID' => $assignment->assignmentID,
                    'sender' => $admin->adminID,
                    'receiver' => $user->userID,
                ]);
            }
        }
    }
}