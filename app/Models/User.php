<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @  use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
        'age',
        'is_breastfeeding',
        'current_kb',
        'education_notifications_enabled',
    ];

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
            'is_breastfeeding' => 'boolean',
            'education_notifications_enabled' => 'boolean',
            'age' => 'integer',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isExpert(): bool
    {
        return $this->role === 'expert';
    }

    public function expert()
    {
        return $this->hasOne(Expert::class);
    }

    public function consultationBookings()
    {
        return $this->hasMany(ConsultationBooking::class);
    }

    public function kbSchedules()
    {
        return $this->hasMany(KbSchedule::class);
    }

    public function kbHistories()
    {
        return $this->hasMany(KbHistory::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function assessmentResults()
    {
        return $this->hasMany(AssessmentResult::class);
    }
}
