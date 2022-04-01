<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAvailabilityRequest;
use App\Http\Resources\ScheduleAvailabilityResource;
use App\Models\ScheduleAvailability;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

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

    /**
     * Store frame of availability.
     *
     * @param StoreAvailabilityRequest $storeAvailabilityRequest
     * @return JsonResponse
     */
    public function store(StoreAvailabilityRequest $storeAvailabilityRequest): JsonResponse
    {
        //Treba ti globalni helper za ovo konvertovanje, ovo nema smisla ovako raditi.
        //Za ovo obavezno treba service, jer ako se bude ovako pravilo u kontrolerima, nastace opsti kurslus.
        $start = Carbon::
                    createFromFormat('Y-m-d H:i:s', $storeAvailabilityRequest->start, config('app.timezone'))
                    ->setTimezone('UTC')->toDateTimeString();

        $end = Carbon::
                    createFromFormat('Y-m-d H:i:s', $storeAvailabilityRequest->end, config('app.timezone'))
                    ->setTimezone('UTC')->toDateTimeString();

        $user =  $storeAvailabilityRequest->user();

//        dd($user->availabilities()->whereBetween('start', [$start, $end])->toSql(), $user->availabilities()->whereBetween('start', [$start, $end])->getBindings());
        //Ovo je super da ubacim u rules. Probaj da implementiras chain of responsibility ako ima smisla.
        //Takodje, moraces da se pozabavis recurring opcijom. To ne bi trebalo da bude problem, dodajes next week na date, i pazis da ne postoji u tom range-u.
        if ($user->availabilities()->whereBetween('start', [$start, $end])->exists() ||
            $user->availabilities()->whereBetween('end', [$start, $end])->exists() ||
            $user->availabilities()->where('start', '<', $start)->where('end', '>', $start)->exists() ||
            $user->availabilities()->where('start', $start)->where('end', $end)->exists()
        ) {
            return response()->json(['message' => 'Invalid date range for availability schedule.'], 422);
        }

        ScheduleAvailability::create([
            'start' => $storeAvailabilityRequest->start,
            'end' => $storeAvailabilityRequest->end,
            'is_recurring' => $storeAvailabilityRequest->is_recurring,
            'user_id' => $storeAvailabilityRequest->user()->id
        ]);

        return response()->json(['message' => 'Availability scheduled.']);
    }
}
