<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'PenjualanID';
    protected $fillable = ['PelangganID', 'TanggalPenjualan', 'TotalHarga', 'PelangganDiskon'];
    protected $casts = [
    'TanggalPenjualan' => 'datetime', 
];
    public $timestamps = true;

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'PelangganID', 'PelangganID');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'PenjualanID', 'PenjualanID');
    }
}
