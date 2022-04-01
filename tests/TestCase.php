<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Hash;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, RefreshDatabase;

    /**
     * Login user to get Bearer token.
     *
     * @return object
     */
    protected function loginUser(): object
    {
        $user = User::factory()->create(['password' => Hash::make("somepassword")]);
        $response = $this->postJson(route('login'), [
            'email' => $user->email,
            'password' => "somepassword"
        ]);

        return json_decode($response->getContent());
    }
}
