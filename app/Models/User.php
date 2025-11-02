<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'phone_number',
        'landline',
        'birth_date',
        'gender',
        'civil_status',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'password',
        'role',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_date' => 'date',
        'is_admin' => 'boolean',
    ];

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // Relationships
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function loginLogs()
    {
        return $this->hasMany(LoginLog::class);
    }

    public function emailVerificationTokens()
    {
        return $this->hasMany(EmailVerificationToken::class);
    }

    public function appointmentStatusChanges()
    {
        return $this->hasMany(AppointmentStatusLog::class, 'changed_by');
    }

    public function cancelledAppointments()
    {
        return $this->hasMany(Appointment::class, 'cancelled_by');
    }

    public function serviceApplications()
    {
        return $this->hasMany(ServiceApplication::class);
    }

    public function reviewedServiceApplications()
    {
        return $this->hasMany(ServiceApplication::class, 'reviewed_by');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id')
            ->where('sender_type', 'user')
            ->orWhere(function($query) {
                $query->where('receiver_id', $this->id)
                      ->where('receiver_type', 'user');
            });
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id')
            ->where('sender_type', 'user');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id')
            ->where('receiver_type', 'user');
    }
}