<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarManufacturer;
use App\Models\CarModel;
use App\Models\ScheduledTrip;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(
            [
                RoleSeeder::class
            ]
        );

        User::factory(10)
            ->create()
            ->each(function ($user) {
                $randomTier = rand(1, 3);

                $user->givePermissionTo("tier.$randomTier.access");
            });

        CarManufacturer::factory()
            ->has(
                CarModel::factory()
                    ->has(
                        Car::factory()
                    )->count(5)
            )
            ->create();

        $cars = Car::all();
        $passengers = User::all();

        ScheduledTrip::factory()
            ->count(20)
            ->sequence(fn ($sequence) => [
                'car_id' => $cars->random()->id,
                'passenger_id' => $passengers->random()->id,
            ])
            ->create();
    }
}
