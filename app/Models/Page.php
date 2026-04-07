<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $table = 'posts';

    protected $fillable = [
        'name',
        'content',
        'image',
        'categories',
        'paramlink',
        'status_flag',
        'website_id',
        'targeting_key_value',
        'rendered_content',
    ];

    /**
     * Scope only active pages.
     */
    public function scopeActive($query)
    {
        return $query->where('status_flag', 0);
    }

    /**
     * Scope to a single website.
     */
    public function scopeForWebsite($query, int $websiteId)
    {
        return $query->where('website_id', $websiteId);
    }
}
