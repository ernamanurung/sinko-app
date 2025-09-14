<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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
        ];
    }

    /**
     * Get the production plans created by this user.
     */
    public function createdProductionPlans(): HasMany
    {
        return $this->hasMany(ProductionPlan::class, 'created_by');
    }

    /**
     * Get the production plans approved by this user.
     */
    public function approvedProductionPlans(): HasMany
    {
        return $this->hasMany(ProductionPlan::class, 'approved_by');
    }

    /**
     * Get the production orders assigned to this user.
     */
    public function assignedProductionOrders(): HasMany
    {
        return $this->hasMany(ProductionOrder::class, 'assigned_to');
    }

    /**
     * Get the production logs created by this user.
     */
    public function productionLogs(): HasMany
    {
        return $this->hasMany(ProductionLog::class, 'changed_by');
    }
}
