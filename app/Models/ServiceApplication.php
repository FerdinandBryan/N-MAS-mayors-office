<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'service_name',
        'service_category',
        'full_name',
        'email',
        'phone',
        'purpose',
        'status',
        'rejection_reason',
        'checked_count',
        'uploaded_count',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'admin_remarks',
    ];

    public function attachments()
    {
        return $this->hasMany(ServiceApplicationAttachment::class);
    }

    protected $casts = [
        'checked_count' => 'integer',
        'uploaded_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}