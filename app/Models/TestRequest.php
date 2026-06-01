<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'test_type',
        'test_link_id',
        'ip_address',
        'user_agent',
        'status',
        'sent_at',
        'expires_at',
        'email_data',
        'notes'
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'expires_at' => 'datetime',
        'email_data' => 'array'
    ];

    public function testLink()
    {
        return $this->belongsTo(TestLink::class);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByIp($query, $ip)
    {
        return $query->where('ip_address', $ip);
    }

    public function scopeRecentRequests($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function isExpired()
    {
        return $this->expires_at && $this->expires_at < now();
    }

    public function markAsSent()
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
            'expires_at' => now()->addHours(6) // Corrigido para 6 horas conforme especificação
        ]);
    }
}
