<?php

namespace App\Services\Timezone;

use Carbon\Carbon;

class DateTimezoneService
{
    /**
     * Convert any date in datetime format ('Y-m-d H:i:s') from application timezone to UTC.
     *
     * @param string $date
     * @return string
     */
    public function convertToUTC(string $date): string
    {
        return Carbon::
                createFromFormat('Y-m-d H:i:s', $date, config('app.timezone'))
                    ->setTimezone('UTC')->toDateTimeString();
    }
}
