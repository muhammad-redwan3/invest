<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use App\Models\User;

class IndustrialCity extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'name_en',
        'code',
        'region',
        'address',
        'city',
        'postal_code',
        'coordinates_lat',
        'coordinates_lng',
        'total_area',
        'available_area',
        'occupied_area',
        'infrastructure_status',
        'establishment_date',
        'contact_phone',
        'contact_email',
        'manager_name',
        'services_available',
        'industrial_sectors',
        'is_active',
        'description',
        'website',
        'facilities',
    ];

    protected $casts = [
        'establishment_date' => 'date',
        'coordinates_lat' => 'decimal:8',
        'coordinates_lng' => 'decimal:8',
        'total_area' => 'decimal:2',
        'available_area' => 'decimal:2',
        'occupied_area' => 'decimal:2',
        'is_active' => 'boolean',
        'services_available' => 'array',
        'industrial_sectors' => 'array',
        'facilities' => 'array',
    ];

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'code', 'is_active', 'infrastructure_status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // Relations
    public function investors()
    {
        return $this->hasMany(Investor::class);
    }

    public function licenses()
    {
        return $this->hasMany(License::class);
    }

    public function managers()
    {
        return $this->belongsToMany(User::class, 'industrial_city_user')->withTimestamps();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRegion($query, $region)
    {
        return $query->where('region', $region);
    }

    public function scopeWithAvailableArea($query)
    {
        return $query->where('available_area', '>', 0);
    }

    // Helper Methods
    public function getOccupancyPercentageAttribute()
    {
        if ($this->total_area <= 0) return 0;
        
        return round(($this->occupied_area / $this->total_area) * 100, 2);
    }

    public function updateOccupiedArea()
    {
        $totalInvestorArea = $this->investors()
            ->where('is_active', true)
            ->sum('allocated_area');
        
        $this->occupied_area = $totalInvestorArea;
        $this->available_area = $this->total_area - $this->occupied_area;
        $this->save();
    }

    public function getFormattedLocationAttribute()
    {
        return "{$this->city}, {$this->region}";
    }

    public function hasAvailableArea($requiredArea = 0)
    {
        return $this->available_area >= $requiredArea;
    }
}