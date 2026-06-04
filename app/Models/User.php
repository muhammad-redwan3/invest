<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\IndustrialCity;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Filament
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active && $this->hasAnyRole(['admin', 'accountant', 'viewer', 'industrial_city_manager']);
    }

    // Relations
    public function receivedPayments()
    {
        return $this->hasMany(Payment::class, 'received_by');
    }

    public function uploadedDocuments()
    {
        return $this->hasMany(Document::class, 'uploaded_by');
    }

    public function industrialCities(): BelongsToMany
    {
        return $this->belongsToMany(IndustrialCity::class, 'industrial_city_user')->withTimestamps();
    }

    public function hasCityRestriction(): bool
    {
        return $this->hasRole('industrial_city_manager') && $this->industrialCities()->exists();
    }

    public function accessibleIndustrialCityIds(): array
    {
        if (!$this->hasCityRestriction()) {
            return IndustrialCity::query()->pluck('id')->all();
        }

        return $this->industrialCities()->pluck('industrial_cities.id')->all();
    }
}
