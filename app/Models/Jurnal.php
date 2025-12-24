<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'no_bukti',
        'keterangan',
        'arus_kas',
        'user_id',
    ];

    public function details()
    {
        return $this->hasMany(JurnalDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Tambahkan method ini
    public function totalDebit()
    {
        return $this->details()->where('tipe', 'debit')->sum('jumlah');
    }
    
    // Tambahkan method ini
    public function totalKredit()
    {
        return $this->details()->where('tipe', 'kredit')->sum('jumlah');
    }
}