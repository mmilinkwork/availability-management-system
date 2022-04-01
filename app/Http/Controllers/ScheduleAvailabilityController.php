<?php

namespace App\Http\Controllers;

use App\Http\Resources\ScheduleAvailabilityResource;
use App\Models\ScheduleAvailability;
use Illuminate\Http\JsonResponse;

class ScheduleAvailabilityController extends Controller
{
    /**
     * Return all availabilities.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $availabilities = ScheduleAvailability::all();

        return response()->json(['availabilities' => ScheduleAvailabilityResource::collection($availabilities)]);
    }
}
