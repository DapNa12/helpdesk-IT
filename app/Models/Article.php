<?php

namespace App\Models;

use App\Support\SearchQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'status',
        'views_count',
    ];

    protected static function booted(): void
    {
        static::creating(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $terms = SearchQuery::terms($keyword);

        if ($terms === []) {
            return $query;
        }

        $title = SearchQuery::normalizedColumn('title');
        $excerpt = SearchQuery::normalizedColumn('excerpt');
        $content = SearchQuery::normalizedColumn('content');
        $tagName = SearchQuery::normalizedColumn('tags.name');

        return $query->where(function (Builder $query) use ($terms, $title, $excerpt, $content, $tagName) {
            foreach ($terms as $term) {
                $pattern = SearchQuery::pattern($term);

                $query->where(function (Builder $q) use ($pattern, $title, $excerpt, $content, $tagName) {
                    $q->whereRaw("{$title} LIKE ? ESCAPE '!'", [$pattern])
                        ->orWhereRaw("{$excerpt} LIKE ? ESCAPE '!'", [$pattern])
                        ->orWhereRaw("{$content} LIKE ? ESCAPE '!'", [$pattern])
                        ->orWhereHas('tags', fn (Builder $tagQuery) => $tagQuery->whereRaw("{$tagName} LIKE ? ESCAPE '!'", [$pattern]));
                });
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ArticleImage::class)->orderBy('position');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(ArticleRating::class);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function helpfulCount(): int
    {
        return $this->ratings()->where('helpful', true)->count();
    }

    public function notHelpfulCount(): int
    {
        return $this->ratings()->where('helpful', false)->count();
    }

    public function helpfulPercentage(): float
    {
        $total = $this->ratings()->count();

        if ($total === 0) {
            return 0;
        }

        return round(($this->helpfulCount() / $total) * 100, 1);
    }

    public function hasRatingFrom(?string $sessionId, ?int $userId = null): bool
    {
        if (! $sessionId && ! $userId) {
            return false;
        }

        return $this->ratings()->where(function ($query) use ($sessionId, $userId) {
            if ($sessionId) {
                $query->orWhere('session_id', $sessionId);
            }
            if ($userId) {
                $query->orWhere('user_id', $userId);
            }
        })->exists();
    }
}
