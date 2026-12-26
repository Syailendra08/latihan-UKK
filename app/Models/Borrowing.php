<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Borrowing extends Model
{
    protected $fillable = [
        'user_id',
        'approved_by',
        'borrow_date',
        'due_date',
        'status',
        'notes',
        'approved_at',
    ];
    // Transaksi dimiliki oleh seorang murid
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Setiap transaksi dapat diapprove oleh admin/petugas
    public function approver(): BelongsTo
    {
        return $this->BelongsTo(User::class, 'approved_by');
    }

    // 1 transaksi memilki banyak detail peminjaman
    public function details(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class);
    }
//  1 Transaksi dapat diajukan banyak pengembalian
    public function returnRequest(): HasMany
    {
        return $this->hasMany(ReturnRequest::class);
    }
}
