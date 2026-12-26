<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BorrowingDetail extends Model
{
    protected $fillable = [
        'borrowing_id',
        'tool_id',
        'quantity',
    ];
    // Detail Peminjaman dimiliki 1 transaksi
    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }
// Detail Peminjaman mengacu 1 alat
    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }
}
