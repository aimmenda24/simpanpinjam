<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    protected $table = 'pinjamen';

    protected $fillable = [
        'user_id',
        'jumlah_pinjaman',
        'sisa_pinjaman',
        'status'
    ];

    public function pembayaran()
    {
        return $this->hasMany(
            Pembayaran::class,
            'pinjaman_id'
        );
    }
}