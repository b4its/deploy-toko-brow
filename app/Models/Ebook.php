<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Ebook extends Model
{
    protected $fillable = [
        'title',
        'synopsis',
        'cover_image',
        'file_path',
        'author',
        'category_id',
        'pages',
        'published_year',
        'is_active',
        'sort_order',
        'read_token',
    ];

    protected $casts = [
        'is_active'      => 'boolean',
        'pages'          => 'integer',
        'published_year' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Ebook $ebook) {
            if (empty($ebook->read_token)) {
                $ebook->read_token = static::generateUniqueToken();
            }
        });

        static::saved(function () {
            static::incrementCacheVersion();
        });

        static::deleted(function () {
            static::incrementCacheVersion();
        });
    }

    public function categoryRelation(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function getCategoryAttribute($value)
    {
        return $this->categoryRelation?->name ?? $value;
    }

    public static function generateUniqueToken(): string
    {
        do {
            $token = hash('sha256', Str::random(40) . microtime());
        } while (static::where('read_token', $token)->exists());

        return $token;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (blank($search)) return $query;

        return $query->where(function (Builder $q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('author', 'like', "%{$search}%")
              ->orWhereHas('categoryRelation', fn (Builder $cq) =>
                  $cq->where('name', 'like', "%{$search}%")
              );
        });
    }

    public function scopeByCategory(Builder $query, ?string $categorySlug): Builder
    {
        if (blank($categorySlug)) return $query;

        return $query->whereHas('categoryRelation', fn (Builder $cq) =>
            $cq->where('slug', $categorySlug)
        );
    }

    public function scopeSorted(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    public function getReadUrlAttribute(): string
    {
        return route('ebook.read', ['token' => $this->read_token]);
    }

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_image && Storage::disk('public_media')->exists($this->cover_image)) {
            return Storage::disk('public_media')->url($this->cover_image);
        }

        return asset('assets/image/image-placeholder.webp');
    }

    public static function incrementCacheVersion(): void
    {
        Cache::increment('ebooks:cache_version');
    }

    public static function getCacheVersion(): int
    {
        return Cache::rememberForever('ebooks:cache_version', fn() => 0);
    }

    public static function getActiveEbooksCached(int $perPage = 8, ?string $search = null, ?string $category = null)
    {
        return static::active()
            ->with('categoryRelation')
            ->search($search)
            ->byCategory($category)
            ->sorted()
            ->paginate($perPage)
            ->withQueryString();
    }

    public static function getStatsCached(): array
    {
        $key = 'ebooks:stats:' . static::getCacheVersion();

        return Cache::remember($key, 3600, function () {
            return [
                'total'      => static::count(),
                'active'     => static::active()->count(),
                'categories' => static::active()->whereHas('categoryRelation')->count(),
            ];
        });
    }
}
