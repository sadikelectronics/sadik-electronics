<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\FlushesSiteCache;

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
