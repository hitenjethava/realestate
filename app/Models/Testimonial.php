<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'author_name',
        'author_role',
        'author_avatar',
        'content',
        'rating',
        'is_active',
        'is_featured',
        'sort_order',
        'submitted_at',
        'published_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'submitted_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->author_name ?: ($this->user?->name ?? 'Anonymous Client');
    }

    public function getDisplayRoleAttribute(): string
    {
        return $this->author_role ?: 'Verified Client';
    }

    public function getDisplayAvatarAttribute(): string
    {
        return $this->author_avatar ?: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&q=80';
    }
}
