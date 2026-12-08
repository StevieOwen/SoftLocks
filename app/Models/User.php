<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable,HasUuids;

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

    protected $primaryKey = 'user_id';
    public $incrementing = false;
    public $keyType = 'string';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'role',
        'is_active',
        'password',
        'created_at',
        'updated_at',
        'email_verified_at',
    ];

    public function orderStatusHistories(): HasMany
    {
        return $this->hasMany(Order_status_history::class, 'changed_by');
    }
    
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id', 'user_id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'recorded_by', 'user_id');
    }

    public function saleReceipts(): HasMany
    {
        return $this->hasMany(Sale_receipt::class, 'issued_by', 'user_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'recorded_by', 'user_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(Audit_log::class, 'user_id', 'user_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class, 'created_by', 'user_id');
    }

    public function stockReceipts(): HasMany
    {
        return $this->hasMany(stock_receipt::class, 'recorderd_by', 'user_id');
    }

    

}
