<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Program extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'duration',
        'description',
        'eligibility',
        'fees',
        'application_deadline',
        'seats',
        'status',
        'is_active',
    ];

    protected $casts = [
        'fees' => 'decimal:2',
        'application_deadline' => 'date',
        'seats' => 'integer',
        'is_active' => 'boolean',
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
