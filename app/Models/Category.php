<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use LogsActivity;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'logo_id',
        'banner_id',
        'seo_title',
        'seo_description',
        'header_title',
        'header_description',
        'description',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    public function banner(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'banner_id');
    }

    public function descendantIds(): array
    {
        $ids = [];
        $queue = [$this->getKey()];

        while ($queue) {
            $children = static::whereIn('parent_id', $queue)->pluck('id')->all();
            $children = array_diff($children, $ids);
            $ids = array_merge($ids, $children);
            $queue = $children;
        }

        return $ids;
    }
}
