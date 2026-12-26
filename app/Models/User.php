<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    protected $fillable = [
        'name',
        'nis_nip',
        'email',
        'department',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
// Satu user bisa melakukan banyak transaksi peminjaman
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }
// 1 user bisa melakukan banyak request
    public function returnRequests(): HasMany
    {
        return $this->hasMany(ReturnRequest::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
    // user sebagai admin/petugas bisa konfirmasi peminjaman
    public function approvedBorrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'approved_by');
    }
    // User role petugas/admin bisa konfirmasi pengembalian
    public function confirmedReturn(): HasMany
    {
        return $this->hasMany(ReturnRequest::class, 'confirmed_by');
    }

}
