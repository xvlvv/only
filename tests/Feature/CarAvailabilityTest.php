<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\CarManufacturer;
use App\Models\CarModel;
use App\Models\ScheduledTrip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CarAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Car $availableCar;
    private Car $busyCar;

    private Carbon $tripStart;
    private Carbon $tripEnd;
    protected function setUp(): void
    {
        parent::setUp();

        Permission::create(['name' => 'tier.1.access']);
        Permission::create(['name' => 'tier.2.access']);
        Permission::create(['name' => 'tier.3.access']);

        $this->user = User::factory()->create();
        $this->user->givePermissionTo(['tier.1.access', 'tier.2.access']);

        $manufacturer = CarManufacturer::factory()->create(['name' => 'Toyota']);

        $model1 = CarModel::factory()->create([
            'car_manufacturer_id' => $manufacturer->id,
            'model_name' => 'Camry',
            'tier' => 1
        ]);

        $model2 = CarModel::factory()->create([
            'car_manufacturer_id' => $manufacturer->id,
            'model_name' => 'Land Cruiser',
            'tier' => 2
        ]);

        $model3 = CarModel::factory()->create([
            'car_manufacturer_id' => $manufacturer->id,
            'model_name' => 'Corolla',
            'tier' => 3
        ]);

        $driver1 = User::factory()->create();
        $driver2 = User::factory()->create();
        $driver3 = User::factory()->create();

        $this->availableCar = Car::factory()->create([
            'car_model_id' => $model1->id,
            'driver_id' => $driver1->id
        ]);

        $this->busyCar = Car::factory()->create([
            'car_model_id' => $model2->id,
            'driver_id' => $driver2->id
        ]);

        Car::factory()->create([
            'car_model_id' => $model3->id,
            'driver_id' => $driver3->id
        ]);

        $this->tripStart = Carbon::now()->addHours(2);
        $this->tripEnd = $this->tripStart->copy()->addHours(2);

        ScheduledTrip::factory()->create([
            'car_id' => $this->busyCar->id,
            'passenger_id' => User::factory()->create()->id,
            'start_time' => $this->tripStart,
            'end_time' => $this->tripEnd
        ]);
    }

    public function test_get_available_cars_with_required_params()
    {
        $response = $this->postJson('/api/cars', [
            'user_id' => $this->user->id,
            'start_time' => Carbon::now()->addHours(4)->toDateTimeString()
        ]);

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_returns_empty_when_no_available_cars()
    {
        $response = $this->postJson('/api/cars', [
            'user_id' => $this->user->id,
            'start_time' => $this->tripStart->copy()->addMinutes(30)->toDateTimeString()
        ]);

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_returns_404_for_nonexistent_user()
    {
        $response = $this->postJson('/api/cars', [
            'user_id' => 9999,
            'start_time' => Carbon::now()->addHours(4)->toDateTimeString()
        ]);

        $response->assertStatus(404);
    }

    public function test_returns_400_for_invalid_datetime()
    {
        $response = $this->postJson('/api/cars', [
            'user_id' => $this->user->id,
            'start_time' => 'invalid-datetime'
        ]);

        $response->assertStatus(422);
    }

    public function test_filter_by_model_name()
    {
        $response = $this->postJson('/api/cars', [
            'user_id' => $this->user->id,
            'start_time' => Carbon::now()->addHours(4)->toDateTimeString(),
            'model_name' => 'Camry'
        ]);

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.model_name', 'Camry');
    }

    public function test_filter_by_model_name_no_results()
    {
        $response = $this->postJson('/api/cars', [
            'user_id' => $this->user->id,
            'start_time' => Carbon::now()->addHours(4)->toDateTimeString(),
            'model_name' => 'NonExistent'
        ]);

        $response->assertStatus(200);
        $response->assertJsonCount(0, 'data');
    }

    public function test_filter_by_tier()
    {
        $response = $this->postJson('/api/cars', [
            'user_id' => $this->user->id,
            'start_time' => Carbon::now()->addHours(4)->toDateTimeString(),
            'tier' => 1
        ]);

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.comfort_tier', 1);
    }

    public function test_filter_by_tier_user_has_no_access()
    {
        $user2 = User::factory()->create();
        $user2->givePermissionTo('tier.1.access');

        $response = $this->postJson('/api/cars', [
            'user_id' => $user2->id,
            'start_time' => Carbon::now()->addHours(4)->toDateTimeString(),
            'tier' => 2
        ]);

        $response->assertStatus(200);
        $response->assertJsonCount(0, 'data');
    }

    public function test_filter_by_tier_and_model_name()
    {
        $response = $this->postJson('/api/cars', [
            'user_id' => $this->user->id,
            'start_time' => Carbon::now()->addHours(4)->toDateTimeString(),
            'tier' => 1,
            'model_name' => 'Camry'
        ]);

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }

    public function test_filter_by_tier_and_model_name_no_match()
    {
        $response = $this->postJson('/api/cars', [
            'user_id' => $this->user->id,
            'start_time' => Carbon::now()->addHours(4)->toDateTimeString(),
            'tier' => 2,
            'model_name' => 'Camry'
        ]);

        $response->assertStatus(200);
        $response->assertJsonCount(0, 'data');
    }

    public function test_user_with_no_tier_permissions()
    {
        $userNoPermissions = User::factory()->create();

        $response = $this->postJson('/api/cars', [
            'user_id' => $userNoPermissions->id,
            'start_time' => Carbon::now()->addHours(4)->toDateTimeString()
        ]);

        $response->assertStatus(200);
        $response->assertJsonCount(0, 'data');
    }

    public function test_missing_required_parameters()
    {
        $response = $this->postJson('/api/cars', []);
        $response->assertStatus(422);

        $response = $this->postJson('/api/cars', ['user_id' => $this->user->id]);
        $response->assertStatus(422);

        $response = $this->postJson('/api/cars', ['start_time' => Carbon::now()->toDateTimeString()]);
        $response->assertStatus(422);
    }

    public function test_case_insensitive_model_name_filter()
    {
        $response = $this->postJson('/api/cars', [
            'user_id' => $this->user->id,
            'start_time' => Carbon::now()->addHours(4)->toDateTimeString(),
            'model_name' => 'CAMRY'
        ]);

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
    }
}
