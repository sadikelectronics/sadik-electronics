<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use LogsActivity;

    /** Sections a role can be given access to: key => label shown in admin. */
    public const SECTIONS = [
        'orders' => 'Orders',
        'products' => 'Products',
        'categories' => 'Categories',
        'brands' => 'Brands',
        'product-attributes' => 'Product Attributes',
        'installation-options' => 'Installation Options',
        'customers' => 'Customers',
        'customer-points' => 'Customer Points',
        'reviews' => 'Reviews',
        'stock-alerts' => 'Stock Alerts',
        'delivery-types' => 'Delivery Types',
        'coupons' => 'Coupons',
        'checkout-discounts' => 'Checkout Discounts',
        'offers' => 'Offers',
        'sliders' => 'Sliders',
        'home-sections' => 'Home Sections',
        'custom-pages' => 'Custom Pages',
        'redirections' => 'Redirections',
        'emi-banks' => 'EMI Banks',
        'questions' => 'Questions',
        'abandoned-carts' => 'Abandoned Carts',
        'specification-templates' => 'Specification Templates',

        // Pages that aren't resources (only "View" applies to these)
        'chat' => 'Live Chat',
        'delivery-areas' => 'City & Delivery Areas',
        'home-seo' => 'Home SEO',
        'site-settings' => 'Site Settings',
        'media' => 'Media Library',
        'sales-report' => 'Sales Report',
    ];

    public const ABILITIES = [
        'view' => 'View',
        'create' => 'Create',
        'edit' => 'Edit',
        'delete' => 'Delete',
    ];

    /** Sections that are single pages, so they only use the "view" ability. */
    public const PAGE_SECTIONS = ['chat', 'delivery-areas', 'home-seo', 'site-settings', 'media', 'sales-report'];

    protected $fillable = ['name', 'is_super', 'permissions'];

    protected function casts(): array
    {
        return [
            'is_super' => 'boolean',
            'permissions' => 'array',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function allows(string $section, string $ability): bool
    {
        return $this->is_super
            || in_array($ability, $this->permissions[$section] ?? [], true);
    }
}
