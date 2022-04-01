<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Tests\TestCase;

class ScheduleAvailabilityTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider dateScheduleDataProvider
     * @return void
     */
    public function successful_schedule($start, $end, $isRecurring, $weeks)
    {
        $response = $this->loginUser();
        $user = $response->user;
        $token = $response->token;

        $response = $this
                    ->withHeaders(['Authorization'=>'Bearer '. $token])
                    ->postJson(route('availabilities.post'), [
                        'start' => $start,
                        'end' => $end,
                        'is_recurring' => $isRecurring,
                        'weeks' => $weeks,
                    ]);

        $response
            ->assertStatus(200)
            ->assertJsonPath('message', "Availability scheduled.");

        $this->assertDatabaseHas('schedule_availabilities', [
            'user_id' => $user->id,
        ]);
    }

    /**
     * @test
     *
     * @dataProvider dateScheduleDataProvider
     * @return void
     */
    public function unsuccessful_schedule($start, $end, $isRecurring, $weeks)
    {
        $response = $this->loginUser();
        $user = $response->user;
        $token = $response->token;

        $response = $this
            ->withHeaders(['Authorization'=>'Bearer '. $token])
            ->postJson(route('availabilities.post'), [
                'start' => $start,
                'end' => $end,
                'is_recurring' => $isRecurring,
                'weeks' => $weeks,
            ]);

        $response
            ->assertStatus(200)
            ->assertJsonPath('message', "Availability scheduled.");

        $this->assertDatabaseHas('schedule_availabilities', [
            'user_id' => $user->id,
        ]);

        $response = $this
            ->withHeaders(['Authorization'=>'Bearer '. $token])
            ->postJson(route('availabilities.post'), [
                'start' => $start,
                'end' => $end,
                'is_recurring' => $isRecurring,
                'weeks' => $weeks,
            ]);

        $response
            ->assertStatus(422)
            ->assertJsonPath('message', "Invalid date range for availability schedule.");
    }

    public function dateScheduleDataProvider()
    {
        $start = Carbon::now()->timezone("UTC")->toDateTimeString();
        $end = Carbon::now()->addMinutes(60)->timezone("UTC")->toDateTimeString();

        return [
            'simple_date_range' => [$start, $end, false, 5],
        ];
    }
}
