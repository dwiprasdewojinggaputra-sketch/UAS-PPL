<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'teacher_id',
        'title',
        'slug',
        'level',
        'short_description',
        'description',
        'price',
        'discount_price',
        'duration',
        'total_sessions',
        'rating',
        'thumbnail',
        'features',
        'objectives',
        'is_popular',
        'is_published',
        'is_registration_closed',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'discount_price' => 'integer',
            'rating' => 'decimal:1',
            'features' => 'array',
            'objectives' => 'array',
            'is_popular' => 'boolean',
            'is_published' => 'boolean',
            'is_registration_closed' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(CourseLesson::class)->orderBy('order_index');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price <= 0) {
            return 'Gratis';
        }
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedDiscountPriceAttribute(): ?string
    {
        if (!$this->discount_price || $this->discount_price <= 0) {
            return null;
        }
        return 'Rp ' . number_format($this->discount_price, 0, ',', '.');
    }

    public function getEffectivePriceAttribute(): int
    {
        return ($this->discount_price && $this->discount_price > 0) ? $this->discount_price : $this->price;
    }
}
