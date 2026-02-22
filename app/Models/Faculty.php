<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Faculty extends Model
{
    protected $table = 'faculty';
    protected $fillable = [
        'name',
        'slug',
        'designation',
        'department',
        'email',
        'phone',
        'biography',
        'image',
        'research_interests',
        'position',
        'status',
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position', 'asc')->orderBy('name', 'asc');
    }
}
