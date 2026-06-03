<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    use HasFactory;

    protected $table = 'motors';

    protected $fillable = [
        'nama_motor',
        'merk_id',
        'harga',
        'stok',
        'warna',
    ];

    public function merk()
    {
        return $this->belongsTo(Merk::class, 'merk_id');
    }
}
