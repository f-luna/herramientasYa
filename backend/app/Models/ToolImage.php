<?php

namespace App\Models;

use Database\Factories\ToolImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['tool_id', 'path', 'alt_text', 'is_cover', 'sort_order'])]
class ToolImage extends Model
{
    /** @use HasFactory<ToolImageFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_cover' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Tool, $this>
     */
    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    protected static function booted(): void
    {
        static::saving(function (ToolImage $image): void {
            if (! $image->is_cover) {
                return;
            }

            $query = static::query()
                ->where('tool_id', $image->tool_id)
                ->where('is_cover', true);

            if ($image->exists) {
                $query->whereKeyNot($image->getKey());
            }

            $query->update(['is_cover' => false]);
        });

        static::deleting(function (ToolImage $image): void {
            if (filled($image->path)) {
                Storage::disk('public')->delete($image->path);
            }
        });
    }
}
