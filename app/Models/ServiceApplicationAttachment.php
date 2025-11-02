<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceApplicationAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_application_id',
        'requirement_name', 
        'file_name',
        'file_path',
        'file_type',
        'file_size',
    ];

    public function serviceApplication()
    {
        return $this->belongsTo(ServiceApplication::class);
    }
}