<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merk extends Model
{
    use HasFactory;

    protected $table = 'merks';

    protected $fillable = [
        'nama_merk',
    ];

    public function motors()
    {
        return $this->hasMany(Motor::class, 'merk_id');
    }
}
