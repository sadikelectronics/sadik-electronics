<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasWhatsAppNumber;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatAssociate extends Model
{
    use FlushesSiteCache;
    use HasWhatsAppNumber;

    protected $fillable = ['image_id', 'phone', 'status', 'sort'];

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }
}
