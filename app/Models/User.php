<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
     * Relasi: User punya banyak reports (laporan)
     * 
     * PENJELASAN:
     * User yang membuat laporan punya hubungan one-to-many
     * satu user bisa membuat banyak laporan
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Helper: Check apakah user adalah admin
     * 
     * CARA PAKAI:
     * if ($user->isAdmin()) {
     *     // bisa akses dashboard admin
     * }
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}
