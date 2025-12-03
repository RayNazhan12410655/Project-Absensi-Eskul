<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_id',
        'department',
        'position',
        'phone',
        'address',
            'is_admin',
        'profile_photo'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function getTodayAttendanceAttribute()
    {
        return $this->attendances()->today()->first();
    }

    public function getMonthlyAttendanceAttribute()
    {
        return $this->attendances()->thisMonth()->get();
    }

    public function getAttendanceStatsAttribute()
    {
        $monthly = $this->monthly_attendance;

        return [
            'total_days' => $monthly->count(),
            'present_days' => $monthly->where('status', 'present')->count(),
            'absent_days' => $monthly->where('status', 'absent')->count(),
            'late_days' => $monthly->where('status', 'late')->count(),
            'half_days' => $monthly->where('status', 'half_day')->count(),
            'total_hours' => $monthly->sum('working_hours')
        ];
    }
}
