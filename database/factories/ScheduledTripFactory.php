<?php

namespace Database\Factories;

use App\Models\ScheduledTrip;
use DateInterval;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScheduledTrip>
 */
class ScheduledTripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startTime = $this->faker->dateTimeInInterval('+1 day', '1 week');

        $endTime = clone $startTime;
        $endTime = $endTime->add(new DateInterval('PT2H'));

        return [
            'start_time' => $startTime,
            'end_time' => $endTime
        ];
    }
}
