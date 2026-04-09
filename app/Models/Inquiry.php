<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'email', 'service', 'location',
        'budget', 'message', 'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    // Scope: unread only
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}
