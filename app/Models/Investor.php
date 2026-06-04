<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Investor extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'national_id',
        'phone',
        'email',
        'address',
        'company_name',
        'project_type',
        'project_status',
        'total_investment_amount',
        'installment_amount',
        'total_installments',
        'contract_date',
        'first_installment_date',
        'payment_frequency',
        'late_fee_percentage',
        'early_payment_discount',
        'commitment_rating',
        'commitment_percentage',
        'paid_installments_count',
        'late_installments_count',
        'average_delay_days',
        'is_active',
        'notes',
        'industrial_city_id',
        'allocated_area',
        'plot_number',
        'plot_status',
    ];

    protected $casts = [
        'contract_date' => 'date',
        'first_installment_date' => 'date',
        'total_investment_amount' => 'decimal:2',
        'installment_amount' => 'decimal:2',
        'late_fee_percentage' => 'decimal:2',
        'early_payment_discount' => 'decimal:2',
        'commitment_percentage' => 'decimal:2',
        'allocated_area' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'national_id', 'project_status', 'commitment_rating'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Relations
    public function industrialCity()
    {
        return $this->belongsTo(IndustrialCity::class);
    }

    public function licenses()
    {
        return $this->hasMany(License::class);
    }

    public function installments()
    {
        return $this->hasMany(Installment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    // Accessors & Mutators
    public function getCommitmentRatingColorAttribute()
    {
        return match($this->commitment_rating) {
            'excellent' => 'success',
            'good' => 'info',
            'average' => 'warning',
            'poor' => 'danger',
            'very_poor' => 'danger',
            default => 'secondary',
        };
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeExcellentRating($query)
    {
        return $query->where('commitment_percentage', '>=', 95);
    }

    public function scopePoorRating($query)
    {
        return $query->where('commitment_percentage', '<', 60);
    }

    // Helper Methods
    public function updateCommitmentRating()
    {
        $paidCount = $this->installments()->where('status', 'paid')->count();
        $onTimeCount = $this->installments()->where('is_on_time', true)->count();
        
        if ($paidCount > 0) {
            $this->commitment_percentage = ($onTimeCount / $paidCount) * 100;
            
            if ($this->commitment_percentage >= 95) {
                $this->commitment_rating = 'excellent';
            } elseif ($this->commitment_percentage >= 80) {
                $this->commitment_rating = 'good';
            } elseif ($this->commitment_percentage >= 60) {
                $this->commitment_rating = 'average';
            } elseif ($this->commitment_percentage >= 40) {
                $this->commitment_rating = 'poor';
            } else {
                $this->commitment_rating = 'very_poor';
            }
            
            $this->save();
        }
    }

    public function getTotalPaidAmount()
    {
        return $this->payments()->sum('amount');
    }

    public function getTotalRemainingAmount()
    {
        return $this->installments()->sum('remaining_amount');
    }

    public function hasActiveLicense()
    {
        return $this->licenses()->where('status', 'active')->exists();
    }
}
