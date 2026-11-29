<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $primaryKey = 'id_menus';
    protected $fillable = ['nama_menus', 'kategori_menus', 'harga_menus', 'stok_menus', 'foto_menus'];
    public function getStatusAttribute(): string {
        if ($this->stok_menus <= 0) {
            return 'habis';
        }
        if ($this->stok_menus <=5) {
            return 'menipis';
        }
        return 'tersedia';
    }
}
