<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'nim_nidn',
        'program_study',
        'phone',
        'password',
        'api_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'api_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function isDosen(): bool
    {
        return $this->role === 'dosen';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function thesis(): HasOne
    {
        return $this->hasOne(Thesis::class, 'student_id');
    }

    public function supervisedTheses(): HasMany
    {
        return $this->hasMany(Thesis::class, 'supervisor_id');
    }

    public function studentSchedules(): HasMany
    {
        return $this->hasMany(GuidanceSchedule::class, 'student_id');
    }

    public function lecturerSchedules(): HasMany
    {
        return $this->hasMany(GuidanceSchedule::class, 'supervisor_id');
    }

    public function issueApiToken(): string
    {
        $plain = 'sb_' . Str::random(40);
        $this->forceFill([
            'api_token' => hash('sha256', $plain),
        ])->save();

        return $plain;
    }
}
