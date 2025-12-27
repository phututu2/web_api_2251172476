<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Doctor extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'email', 'password', 'full_name', 'phone_number', 
        'specialization', 'qualification', 'experience', 
        'consultation_fee', 'rating', 'is_active'
    ];

    protected $hidden = ['password'];

    // Quan hệ: Một bác sĩ có nhiều lịch làm việc [cite: 153]
    public function schedules() {
        return $this->hasMany(DoctorSchedule::class);
    }

    // Quan hệ: Một bác sĩ có nhiều lịch hẹn [cite: 191]
    public function appointments() {
        return $this->hasMany(Appointment::class);
    }
}