<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'investor_id',
        'type',
        'title',
        'message',
        'scheduled_date',
        'sent_at',
        'status',
        'channel',
        'related_installment_id',
        'related_license_id',
        'days_before',
        'error_message',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'sent_at' => 'datetime',
    ];

    // Relations
    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }

    public function relatedInstallment()
    {
        return $this->belongsTo(Installment::class, 'related_installment_id');
    }

    public function relatedLicense()
    {
        return $this->belongsTo(License::class, 'related_license_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeScheduledForToday($query)
    {
        return $query->where('status', 'pending')
                    ->whereDate('scheduled_date', '<=', now());
    }

    // Helper Methods
    public function markAsSent()
    {
        $this->status = 'sent';
        $this->sent_at = now();
        $this->save();
        
        return $this;
    }

    public function markAsFailed($errorMessage = null)
    {
        $this->status = 'failed';
        $this->error_message = $errorMessage;
        $this->save();
        
        return $this;
    }

    public function markAsRead()
    {
        $this->status = 'read';
        $this->save();
        
        return $this;
    }
}
