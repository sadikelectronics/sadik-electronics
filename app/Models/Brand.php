<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Brand extends Model
{
    use LogsActivity;

    protected $fillable = [
        'name',
        'slug',
        'sold_by',
        'priority',
        'logo_id',
        'banner_id',
        'seo_title',
        'seo_description',
        'header_title',
        'header_description',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    public function banner(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'banner_id');
    }
}
