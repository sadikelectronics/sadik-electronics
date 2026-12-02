<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class CustomPage extends Model
{
    use LogsActivity;

    /** These two are linked from the account sidebar, so their URLs must not change or be deleted. */
    public const PROTECTED_SLUGS = ['privacy-policy', 'terms-and-conditions'];

    protected $fillable = ['title', 'slug', 'seo_title', 'seo_description', 'content'];

    public function isProtected(): bool
    {
        return in_array($this->slug, self::PROTECTED_SLUGS, true);
    }
}
