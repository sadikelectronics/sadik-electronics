<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\LogsActivity;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeBanner extends Model
{
    use FlushesSiteCache;
    use LogsActivity;

    protected $fillable = ['position', 'image_id', 'url'];

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    public static function forPosition(string $position): ?self
    {
        return static::with('image')->where('position', $position)->first();
    }
}
