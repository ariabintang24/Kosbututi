<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'address',
        'gender',
        'marital_status',
        'is_active',
        'password',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Hanya email yang di-whitelist yang boleh akses Filament.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        $whitelist = [
            'admin@gmail.com',
        ];

        $email = strtolower($this->email ?? '');
        $allowed = array_map('strtolower', $whitelist);

        return in_array($email, $allowed, true);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
