<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Carbon\Carbon;

class License extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'investor_id',
        'license_number',
        'license_type',
        'duration_type',
        'project_size',
        'issue_date',
        'expiry_date',
        'renewal_period_months',
        'status',
        'requires_building_permit',
        'requires_environmental_permit',
        'requires_safety_permit',
        'last_renewal_date',
        'renewal_count',
        'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'last_renewal_date' => 'date',
        'requires_building_permit' => 'boolean',
        'requires_environmental_permit' => 'boolean',
        'requires_safety_permit' => 'boolean',
    ];

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['license_number', 'status', 'expiry_date'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Relations
    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'related_license_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->where('status', 'active')
                    ->where('expiry_date', '<=', Carbon::now()->addDays($days))
                    ->where('expiry_date', '>=', Carbon::now());
    }

    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', Carbon::now());
    }

    // Helper Methods
    public function isExpiringSoon($days = 30)
    {
        if (!$this->expiry_date) {
            return false;
        }
        
        return $this->expiry_date->lte(Carbon::now()->addDays($days)) 
               && $this->expiry_date->gte(Carbon::now());
    }

    public function isExpired()
    {
        if (!$this->expiry_date) {
            return false;
        }
        
        return $this->expiry_date->lt(Carbon::now());
    }

    public function getDaysUntilExpiry()
    {
        if (!$this->expiry_date) {
            return null;
        }
        
        return Carbon::now()->diffInDays($this->expiry_date, false);
    }

    public function renew($months = null)
    {
        $months = $months ?? $this->renewal_period_months ?? 12;
        
        $this->last_renewal_date = Carbon::now();
        $this->expiry_date = Carbon::now()->addMonths($months);
        $this->renewal_count++;
        $this->status = 'active';
        $this->save();
        
        return $this;
    }
}
