<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'username',
        'password',
        'is_adult',
        'is_active',
        'priority',
        'usage_count',
        'last_used_at',
        'notes'
    ];

    protected $casts = [
        'is_adult' => 'boolean',
        'is_active' => 'boolean',
        'last_used_at' => 'datetime',
        'priority' => 'integer',
        'usage_count' => 'integer'
    ];

    public function testRequests()
    {
        return $this->hasMany(TestRequest::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAdult($query, $isAdult = true)
    {
        return $query->where('is_adult', $isAdult);
    }

    public function scopeByPriority($query)
    {
        return $query->orderBy('priority', 'asc');
    }

    public function incrementUsage()
    {
        $this->increment('usage_count');
        $this->update(['last_used_at' => now()]);
    }
}
