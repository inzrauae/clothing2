<?php

namespace App\Models;

use App\Notifications\CustomerResetPassword;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A shopper, matched by phone. Customers who register can sign in with a password (guard "customer"). */
class Customer extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'phone', 'alt_phone', 'address', 'city', 'district', 'notes'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'registered_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    /** "Forgot password?" email with a link to the storefront reset page. */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new CustomerResetPassword($token));
    }

    public function hasAccount(): bool
    {
        return filled($this->password);
    }

    /** Orders the signed-in customer is allowed to see. */
    public function accountOrders(): HasMany
    {
        return $this->orders()->where('in_account', true);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** Normalise Sri Lankan numbers to 07XXXXXXXX so the same person is matched. */
    public static function normalisePhone(string $phone): string
    {
        $d = preg_replace('/\D/', '', $phone);
        if (str_starts_with($d, '94') && strlen($d) === 11) {
            $d = '0'.substr($d, 2);
        }

        return $d;
    }
}
