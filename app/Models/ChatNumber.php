<?php

namespace App\Models;

use App\Models\Concerns\HasWhatsAppNumber;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\FlushesSiteCache;

class ChatNumber extends Model
{
    use HasWhatsAppNumber;
    use FlushesSiteCache;

    protected $fillable = ['phone', 'status', 'sort'];
}
