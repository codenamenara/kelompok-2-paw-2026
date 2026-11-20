<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = ['user_id', 'nomor_meja', 'catatan', 'total_harga', 'status'];

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}