<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\FlushesSiteCache;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeBanner extends Model
{
    use LogsActivity;
    use FlushesSiteCache;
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
