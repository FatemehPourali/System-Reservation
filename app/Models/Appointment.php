<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Query\Builder;
use Milito\QueryFilter\Contracts\QueryFilterContract;
use Milito\QueryFilter\QueryFilterScope;

/**
 * Class Appointment
 *
 * @property-read int $id
 * @property int      $user_id
 * @property int      $consultant_id
 * @property int      $status
 * @property Carbon   $start_time
 * @property Carbon   $end_time
 * @property Carbon   $created_at
 * @property Carbon   $updated_at
 *
 * @method static Builder filter(QueryFilterContract $filters)
 *
 */class Appointment extends Model
{
    use HasFactory , QueryFilterScope;

    const Canceled = 0;
    const Reserved = 1;
    const AppointmentStatus = [
        self::Canceled    => "Canceled",
        self::Reserved    => "Reserved",
    ];

    const AppointmentText = [
        self::Canceled    => "کنسل شده",
        self::Reserved    => "رزرو شده",
    ];
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id', 'consultant_id', 'status', 'start_time', 'end_time'
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class , "user_id");
    }

    public function consultant(): BelongsTo
    {
        return $this->belongsTo(User::class , "consultant_id");
    }
}
