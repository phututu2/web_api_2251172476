<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Bắt buộc để hết lỗi 'tokens()'

class Patient extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'email', 'password', 'full_name', 'phone_number', 
        'date_of_birth', 'gender', 'address', 'blood_type', 'emergency_contact'
    ];

    protected $hidden = ['password'];

    // Quan hệ: Một bệnh nhân có nhiều lịch hẹn
    public function appointments() {
        return $this->hasMany(Appointment::class);
    }
}