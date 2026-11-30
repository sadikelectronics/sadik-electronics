<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Slider extends Model
{
    use LogsActivity;
    protected $fillable = ['name', 'short_title', 'description', 'url', 'status', 'priority', 'image_id'];

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }
}
