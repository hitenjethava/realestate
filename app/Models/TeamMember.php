<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamMember extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'title',
        'location',
        'avatar',
        'rating',
        'sales_count',
        'sales_label',
        'bio',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'rating' => 'decimal:1',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: ($this->user?->name ?? 'Team Member');
    }

    public function getDisplayRoleAttribute(): string
    {
        return trim(implode(' · ', array_filter([$this->title, $this->location])));
    }

    public function getDisplayStatsAttribute(): string
    {
        $count = $this->sales_count ? number_format((int) $this->sales_count) : '0';
        $label = $this->sales_label ?: 'sales';

        return sprintf('%.1f · %s+ %s', (float) $this->rating, $count, $label);
    }
}
