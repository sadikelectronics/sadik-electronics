<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasWhatsAppNumber;
use Illuminate\Database\Eloquent\Model;

class ChatNumber extends Model
{
    use FlushesSiteCache;
    use HasWhatsAppNumber;

    protected $fillable = ['phone', 'status', 'sort'];
}
