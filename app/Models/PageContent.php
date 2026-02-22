<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PageContent extends Model
{
    protected $fillable = [
        'page_name',
        'section',
        'title',
        'content',
        'image',
        'status',
    ];

    public function setPageNameAttribute($value)
    {
        $this->attributes['page_name'] = Str::slug($value);
    }

    public function setSectionAttribute($value)
    {
        $this->attributes['section'] = Str::slug($value);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForPage($query, $pageName)
    {
        return $query->where('page_name', $pageName);
    }
}
