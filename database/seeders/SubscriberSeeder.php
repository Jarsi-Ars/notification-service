<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Subscriber;
use Illuminate\Database\Seeder;

final class SubscriberSeeder extends Seeder
{
    public function run(): void
    {
        Subscriber::factory()->count(8)->create();
    }
}
