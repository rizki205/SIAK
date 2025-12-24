<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaldoAwalKas extends Model
{
    use HasFactory;

    protected $fillable = ['tahun', 'jumlah'];
    
    protected $casts = [
        'tahun' => 'integer',
        'jumlah' => 'decimal:2'
    ];
}