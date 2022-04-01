<?php

namespace Tests\Feature;

use App\Models\ScheduleAvailability;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GetAllAvailabilitiesTest extends TestCase
{
    /**
     * @test
     * @return void
     */
    public function all_availabilities()
    {
        $token = $this->loginUser();
        $this->createAvailabilities();

        $response = $this->withHeaders(['Authorization'=>'Bearer '. $token])->getJson(route('availabilities.get'));

        $response->assertStatus(200);
    }

    /**
     * Login user to get Bearer token.
     *
     * @return string
     */
    private function loginUser(): string
    {
        $user = User::factory()->create(['password' => Hash::make("somepassword")]);
        $response = $this->postJson(route('login'), [
            'email' => $user->email,
            'password' => "somepassword"
        ]);

        return json_decode($response->getContent())->token;
    }

    /**
     * Create list of availabilities.
     *
     * @return void
     */
    private function createAvailabilities()
    {
        ScheduleAvailability::factory(10)->create();
    }
}
