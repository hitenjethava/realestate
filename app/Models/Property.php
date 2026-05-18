<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_type_id',
        'team_member_id',
        'title',
        'slug',
        'status',
        'price',
        'price_suffix',
        'location',
        'area',
        'bedrooms',
        'bathrooms',
        'garage_spaces',
        'year_built',
        'description',
        'amenities',
        'is_featured',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'amenities' => 'array',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class, 'property_type_id');
    }

    public function teamMember(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function favoredByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorite_properties')->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$'.number_format($this->price);
    }

    public function getFormattedPublishedAtAttribute(): ?string
    {
        return $this->published_at?->format('M j, Y');
    }

    public function getPrimaryImageUrlAttribute(): ?string
    {
        return $this->images->first()?->url;
    }

    public function scopePublished($query)
    {
        return $query
            ->where('is_published', true)
            ->where(function ($inner): void {
                $inner->whereNull('published_at')
                    ->orWhere('published_at', '<=', Carbon::now());
            });
    }
}
