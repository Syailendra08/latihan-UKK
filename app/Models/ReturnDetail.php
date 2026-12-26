<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnDetail extends Model
{
    protected $fillable = [
        'return_request_id',
        'borrowing_detail_id',
        'quantity',
        'reported_condition',
        'received_condition',
        'notes'
    ];
    //Detail pengembalian dimiliki pengajuan pengembalian
    public function returnRequest(): BelongsTo
    {
        return $this->belongsTo(ReturnRequest::class);
    }
    // Detail Pengajuan menacu pada detail Peminjaman
    public function borrowingDetail(): BelongsTo
    {
        return $this->belongsTo(BorrowingDetail::class);
    }
}
