<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurnal;
use App\Models\JurnalDetail;

class BukuBesarController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua akun unik untuk filter
        $akunList = JurnalDetail::select('akun')->distinct()->orderBy('akun')->pluck('akun');

        // Query dasar untuk JurnalDetail dengan relasi jurnal
        $query = JurnalDetail::with('jurnal')->orderBy('created_at');

        // Filter berdasarkan akun jika dipilih
        if ($request->has('akun') && $request->akun != '') {
            $query->where('akun', $request->akun);
        }

        $jurnalDetails = $query->get();
            
        // Siapkan data buku besar
        $bukuBesar = [];
        $saldo = 0;

        foreach ($jurnalDetails as $detail) {
            $debit = $detail->tipe === 'debit' ? $detail->jumlah : 0;
            $kredit = $detail->tipe === 'kredit' ? $detail->jumlah : 0;
            
            // Jika filter akun dipilih, hitung saldo per akun
            if ($request->has('akun') && $request->akun != '') {
                $saldo += ($debit - $kredit);
            }

            $bukuBesar[] = [
                'tanggal' => $detail->jurnal->tanggal,
                'no_bukti' => $detail->jurnal->no_bukti,
                'akun' => $detail->akun,
                'debit' => $debit,
                'kredit' => $kredit,
                'saldo' => $request->has('akun') && $request->akun != '' ? $saldo : null,
            ];
        }

        return view('buku_besar.index', compact('bukuBesar', 'akunList'));
    }
}