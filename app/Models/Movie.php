<?php

namespace App\Models;

use Database\Factories\MovieFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Movie extends Model
{
    /** @use HasFactory<MovieFactory> */
    use HasFactory;

    protected $fillable = ['title', 'genre_id', 'platform_id', 'watch_date', 'watched'];

    public function defaultPosterUrl(): ?string
    {
        $name = Str::slug($this->title);

        foreach (['webp', 'jpg'] as $extension) {
            $path = "posters/{$name}.{$extension}";
            if (is_file(public_path($path))) {
                return asset($path);
            }
        }

        return null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
}
