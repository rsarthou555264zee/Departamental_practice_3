<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    public const CATEGORIES = ['Fiction', 'Nonfiction', 'Academic', "Children's Books"];

    public const STATUSES = ['Available', 'Unavailable'];

    protected $fillable = [
        'title',
        'author',
        'category',
        'unit_price',
        'description',
        'availability_status',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeFilter(Builder $query, ?string $category, ?string $availability): Builder
    {
        return $query
            ->when(in_array($category, self::CATEGORIES, true),
                fn (Builder $q) => $q->where('category', $category))
            ->when(in_array($availability, self::STATUSES, true),
                fn (Builder $q) => $q->where('availability_status', $availability));
    }
}
