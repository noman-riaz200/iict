<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'application_id',
        'program_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'gender',
        'date_of_birth',
        'nationality',
        'present_address',
        'permanent_address',
        'ssc_gpa',
        'hsc_gpa',
        'board_ssc',
        'board_hsc',
        'year_ssc',
        'year_hsc',
        'photo',
        'status',
        'remarks',
        'submitted_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'ssc_gpa' => 'decimal:2',
        'hsc_gpa' => 'decimal:2',
        'year_ssc' => 'integer',
        'year_hsc' => 'integer',
        'submitted_at' => 'datetime',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
