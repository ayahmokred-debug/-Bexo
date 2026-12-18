<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Notifications\ApplicationStatusNotification;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $user = User::first();

        if (!$user) {
            return;
        }

        $statuses = ['approved', 'rejected'];
        $roles    = ['seller', 'delivery', 'company'];

        $user->notify(
            new ApplicationStatusNotification(
                $statuses[array_rand($statuses)],
                $roles[array_rand($roles)]
            )
        );
    }
}
