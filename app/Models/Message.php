<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'sender_type',
        'receiver_id',
        'receiver_type',
        'message',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the sender (User or Admin)
     */
    public function sender()
    {
        if ($this->sender_type === 'user') {
            return $this->belongsTo(User::class, 'sender_id');
        }
       
        return null;
    }

    /**
     * Get the receiver (User or Admin)
     */
    public function receiver()
    {
        if ($this->receiver_type === 'user') {
            return $this->belongsTo(User::class, 'receiver_id');
        }
        
        return null;
    }

    /**
     * Scope to get messages for a specific user conversation
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where(function ($subQ) use ($userId) {
                $subQ->where('sender_id', $userId)
                    ->where('sender_type', 'user');
            })->orWhere(function ($subQ) use ($userId) {
                $subQ->where('receiver_id', $userId)
                    ->where('receiver_type', 'user');
            });
        });
    }

    /**
     * Scope to get unread messages
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Mark message as read
     */
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }
}