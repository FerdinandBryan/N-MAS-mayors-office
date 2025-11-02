<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'icon',
        'description',
        'color',
        'category',
        'requirements'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'requirements' => 'array', 
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all service applications for this service
     */
    public function serviceApplications()
    {
        return $this->hasMany(ServiceApplication::class, 'service_id');
    }

    /**
     * Scope to filter by category
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope to filter assistive devices
     */
    public function scopeAssistive($query)
    {
        return $query->where('category', 'assistive');
    }

    /**
     * Scope to filter financial assistance
     */
    public function scopeFinancial($query)
    {
        return $query->where('category', 'financial');
    }

    /**
     * Scope to filter permits
     */
    public function scopePermits($query)
    {
        return $query->where('category', 'permits');
    }
}