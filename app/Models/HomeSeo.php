<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use Illuminate\Database\Eloquent\Model;

class HomeSeo extends Model
{
    use FlushesSiteCache;

    protected $table = 'home_seo';

    protected $fillable = ['meta_title', 'meta_description', 'marquee_text', 'content'];

    public static function current(): self
    {
        return static::first() ?? static::create([]);
    }
}
