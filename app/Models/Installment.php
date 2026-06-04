<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Carbon\Carbon;

class Installment extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'investor_id',
        'installment_number',
        'amount',
        'due_date',
        'paid_date',
        'status',
        'delay_days',
        'late_fee',
        'discount',
        'paid_amount',
        'remaining_amount',
        'is_on_time',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_date' => 'date',
        'amount' => 'decimal:2',
        'late_fee' => 'decimal:2',
        'discount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'is_on_time' => 'boolean',
    ];

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'paid_date', 'paid_amount'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Relations
    public function investor()
    {
        return $this->belongsTo(Investor::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'related_installment_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')
                    ->orWhere(function($q) {
                        $q->where('status', 'pending')
                          ->where('due_date', '<', Carbon::now());
                    });
    }

    public function scopeDueSoon($query, $days = 7)
    {
        return $query->where('status', 'pending')
                    ->where('due_date', '<=', Carbon::now()->addDays($days))
                    ->where('due_date', '>=', Carbon::now());
    }

    // Helper Methods
    public function markAsPaid($amount, $paymentDate = null)
    {
        $paymentDate = $paymentDate ?? Carbon::now();
        
        $this->paid_date = $paymentDate;
        $this->paid_amount += $amount;
        $this->remaining_amount = $this->amount + $this->late_fee - $this->discount - $this->paid_amount;
        
        // حساب أيام التأخير
        if ($paymentDate->gt($this->due_date)) {
            $this->delay_days = $paymentDate->diffInDays($this->due_date);
            $this->is_on_time = false;
            
            // حساب غرامة التأخير
            $investor = $this->investor;
            if ($investor && $investor->late_fee_percentage > 0) {
                $this->late_fee = ($this->amount * $investor->late_fee_percentage / 100) * ceil($this->delay_days / 30);
            }
        } else {
            $this->is_on_time = true;
            
            // تطبيق خصم الدفع المبكر
            $investor = $this->investor;
            if ($investor && $investor->early_payment_discount > 0) {
                $this->discount = $this->amount * $investor->early_payment_discount / 100;
            }
        }
        
        // تحديث الحالة
        if ($this->remaining_amount <= 0) {
            $this->status = 'paid';
            $this->remaining_amount = 0;
        } else {
            $this->status = 'partially_paid';
        }
        
        $this->save();
        
        // تحديث تصنيف المستثمر
        $this->investor->updateCommitmentRating();
        
        return $this;
    }

    public function isOverdue()
    {
        return $this->status !== 'paid' && $this->due_date->lt(Carbon::now());
    }

    public function isDueSoon($days = 7)
    {
        return $this->status === 'pending' 
               && $this->due_date->lte(Carbon::now()->addDays($days))
               && $this->due_date->gte(Carbon::now());
    }

    public function getTotalAmount()
    {
        return $this->amount + $this->late_fee - $this->discount;
    }
}
