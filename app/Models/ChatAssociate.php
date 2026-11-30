<?php

namespace App\Models;

use App\Models\Concerns\HasWhatsAppNumber;
use Awcodes\Curator\Models\Media;
use App\Models\Concerns\FlushesSiteCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatAssociate extends Model
{
    use HasWhatsAppNumber;
    use FlushesSiteCache;

    protected $fillable = ['image_id', 'phone', 'status', 'sort'];

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }
}
