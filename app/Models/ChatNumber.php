<?php

namespace App\Models;

use App\Models\Concerns\HasWhatsAppNumber;
use Illuminate\Database\Eloquent\Model;

class ChatNumber extends Model
{
    use HasWhatsAppNumber;

    protected $fillable = ['phone', 'status', 'sort'];
}
