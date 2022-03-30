<?php

namespace Tests\Feature;

use Tests\TestCase;

class UserRegisterTest extends TestCase
{
    /**
     * @test
     * @dataProvider userDataProvider
     * @return void
     */
    public function user_register($name, $email, $password)
    {
        $response = $this->postJson(route('register'), [
            'name' => $name,
            'email' => $email,
            'password' => $password
        ]);

        $response
            ->assertStatus(200)
            ->assertJsonPath('name', $name)
            ->assertJsonPath('email', $email);

        $this->assertDatabaseHas('users', [
            'name' => $name,
            'email' => $email,
        ]);
    }

    /**
     * @test
     * @dataProvider invalidUserDataProvider
     * @return void
     */
    public function user_validation($name, $email, $password, $expectedMessage)
    {
        $response = $this->postJson(route('register'), [
            'name' => $name,
            'email' => $email,
            'password' => $password
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonPath('message', $expectedMessage);

        if (!$name && !$email && !$password) {
            $this->assertDatabaseMissing('users', [
                'email' => $email,
            ]);
        }
    }

    /**
     * Test cases for successful user registration.
     *
     * @return string[][]
     */
    public function userDataProvider(): array
    {
        return [
            'first_user' => ['Test Pera', 'pera@yopmail.com', 'pera123'],
            'second_user' => ['Test Mika', 'mika@yopmail.com', 'mika123'],
            'third_user' => ['Test Zika', 'zika@yopmail.com', 'zika123'],
        ];
    }

    /**
     * Test cases for validation rules in user registration process.
     *
     * @return string[][]
     */
    public function invalidUserDataProvider(): array
    {
        return [
            'empty_fields' => ['', '', '', 'The name field is required. (and 2 more errors)'],
            'wrong_email' => ['Pera', 'wrong email', 'pera123', 'The email must be a valid email address.'],
            'wrong_password' => ['Pera', 'pera@yopmail.com', 'bad', 'The password must be at least 7 characters.']
        ];
    }
}
