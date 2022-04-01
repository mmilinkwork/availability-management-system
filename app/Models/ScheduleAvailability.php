<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleAvailability extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'start',
        'end',
        'is_recurring',
        'user_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start' => 'datetime:Y-m-d h:i:s',
        'end' => 'datetime:Y-m-d h:i:s',
    ];

    /**
     * Get user that owns this model.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mutator for start date. Timezone awareness.
     *
     *
     * @param $value
     * @return Carbon
     */
    public function getStartAttribute($value): Carbon
    {
        return Carbon::
                createFromFormat('Y-m-d H:i:s', $value, 'UTC')
                ->setTimezone(config('app.timezone'));
    }

    /**
     * Mutator for end date. Timezone awareness.
     *
     * @param $value
     * @return Carbon
     */
    public function getEndAttribute($value): Carbon
    {
        return Carbon::
                createFromFormat('Y-m-d H:i:s', $value, 'UTC')
                ->setTimezone(config('app.timezone'));
    }

    /**
     * Mutator for start date. Timezone awareness.
     *
     *
     * @param $value
     * @return void
     */
    public function setStartAttribute($value): void
    {
        $this->attributes['start'] = Carbon::
                                    createFromFormat('Y-m-d H:i:s', $value, config('app.timezone'))
                                    ->setTimezone('UTC')->toDateTimeString();
    }

    /**
     * Mutator for end date. Timezone awareness.
     *
     * @param $value
     * @return void
     */
    public function setEndAttribute($value): void
    {
        $this->attributes['end'] = Carbon::
                                    createFromFormat('Y-m-d H:i:s', $value, config('app.timezone'))
                                    ->setTimezone('UTC')->toDateTimeString();
    }
}
