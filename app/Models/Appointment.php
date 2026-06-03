<?php

namespace App\Models;

use App\Enums\NotificationMethod;
use Carbon\Carbon;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use HasFactory;

    public const int PER_PAGE = 15;

    protected $fillable = [
        'client_id',
        'appointment_at',
        'description',
        'notification_method',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'notification_method' => NotificationMethod::class,
        ];
    }

    protected function appointmentAt(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value ? Carbon::parse($value)->setTimezone(config('app.display_timezone')) : null,
            set: fn (mixed $value) => $value ? Carbon::parse($value)->setTimezone('UTC')->format('Y-m-d H:i:s') : null,
        );
    }

    public function scopeFromDate(Builder $query, ?string $date): void
    {
        $query->when($date, fn ($q) => $q->where('appointment_at', '>=',
            Carbon::createFromFormat('Y-m-d\TH:i', $date, config('app.display_timezone'))->utc()
        ));
    }

    public function scopeToDate(Builder $query, ?string $date): void
    {
        $query->when($date, fn ($q) => $q->where('appointment_at', '<=',
            Carbon::createFromFormat('Y-m-d\TH:i', $date, config('app.display_timezone'))->utc()
        ));
    }

    public function scopeForEgn(Builder $query, ?string $egn): void
    {
        $query->when($egn, fn ($q) => $q->whereHas('client', fn ($q) => $q->where('egn', $egn)));
    }

    /**
     * Matches appointments strictly within $minutes of $utc (exclusive endpoints).
     * Exactly $minutes apart is allowed; anything less is not.
     */
    public function scopeWithinWindow(Builder $query, Carbon $utc, int $minutes = 30): void
    {
        $query
            ->where('appointment_at', '>', $utc->copy()->subMinutes($minutes))
            ->where('appointment_at', '<', $utc->copy()->addMinutes($minutes));
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** Used by the table component's default delete confirmation label. */
    public function getNameAttribute(): string
    {
        return $this->client->full_name;
    }
}
