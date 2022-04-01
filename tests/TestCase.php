<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, RefreshDatabase;

    /**
     * Login user to get Bearer token.
     *
     * @return string
     */
    protected function loginUser(): string
    {
        $user = User::factory()->create(['password' => Hash::make("somepassword")]);
        $response = $this->postJson(route('login'), [
            'email' => $user->email,
            'password' => "somepassword"
        ]);

        return json_decode($response->getContent())->token;
    }
}
