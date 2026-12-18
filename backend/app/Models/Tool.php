<?php

namespace App\Models;

use App\Enums\ToolStatus;
use Database\Factories\ToolFactory;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'short_description',
    'description',
    'how_to_use',
    'component_key',
    'status',
    'is_featured',
    'sort_order',
    'published_at',
    'search_keywords',
    'meta_title',
    'meta_description',
])]
class Tool extends Model
{
    /** @use HasFactory<ToolFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ToolStatus::class,
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<ToolImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ToolImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return HasOne<ToolImage, $this>
     */
    public function coverImage(): HasOne
    {
        return $this->hasOne(ToolImage::class)->where('is_cover', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @param  Builder<Tool>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('status', ToolStatus::Published)
            ->whereNotNull('published_at')
            ->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('is_active', true));
    }

    /**
     * @param  Builder<Tool>  $query
     */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $pattern = '%'.mb_substr($term, 0, 100).'%';

        $query->where(function (Builder $query) use ($pattern): void {
            $query->whereLike('name', $pattern, caseSensitive: false)
                ->orWhereLike('short_description', $pattern, caseSensitive: false)
                ->orWhereLike('search_keywords', $pattern, caseSensitive: false);
        });
    }

    /**
     * @param  Builder<Tool>  $query
     */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * @param  Builder<Tool>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    public function isVisible(): bool
    {
        return $this->status === ToolStatus::Published
            && $this->published_at !== null
            && (bool) $this->category?->is_active;
    }

    public function renderedDescription(): string
    {
        return RichContentRenderer::make($this->description)->toHtml();
    }

    public function renderedHowToUse(): ?string
    {
        return filled($this->how_to_use)
            ? RichContentRenderer::make($this->how_to_use)->toHtml()
            : null;
    }

    public function metaTitle(): string
    {
        return filled($this->meta_title)
            ? $this->meta_title
            : $this->name.' | HerramientasYa';
    }

    public function metaDescription(): string
    {
        return filled($this->meta_description)
            ? $this->meta_description
            : $this->short_description;
    }

    public function coverUrl(): ?string
    {
        $image = $this->coverImage;

        return $image ? Storage::disk('public')->url($image->path) : null;
    }

    protected static function booted(): void
    {
        static::saving(function (Tool $tool): void {
            if ($tool->status === ToolStatus::Published && $tool->published_at === null) {
                $tool->published_at = now();
            }
        });

        static::deleting(function (Tool $tool): void {
            $tool->images()->get()->each(fn (ToolImage $image) => $image->delete());
        });
    }
}
