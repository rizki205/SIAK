<?php

namespace App\Http\Controllers;

use App\Models\SaldoAwalKas;
use Illuminate\Http\Request;
use App\Helpers\LogHelper;
use Illuminate\Support\Facades\Auth;

class SaldoAwalKasController extends Controller
{
    public function edit()
    {
        $saldoAwal = SaldoAwalKas::firstOrCreate(
            ['tahun' => date('Y')],
            ['jumlah' => 215000000]
        );
        
        return view('saldo_awal.edit', compact('saldoAwal'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'jumlah' => 'required|numeric|min:0',
            'tahun' => 'required|integer|min:2000|max:2100'
        ]);

        // Cari saldo sebelumnya
        $saldoSebelumnya = SaldoAwalKas::where('tahun', $validated['tahun'])->first();
        
        // Format angka untuk display
        $jumlahSebelumnya = $saldoSebelumnya ? number_format($saldoSebelumnya->jumlah, 0, ',', '.') : '0';
        $jumlahBaru = number_format($validated['jumlah'], 0, ',', '.');

        // Update atau buat saldo baru
        SaldoAwalKas::updateOrCreate(
            ['tahun' => $validated['tahun']],
            ['jumlah' => $validated['jumlah']]
        );

        // Catat log aktivitas
        $deskripsi = "Mengubah saldo awal kas tahun {$validated['tahun']} dari Rp {$jumlahSebelumnya} menjadi Rp {$jumlahBaru}";
        LogHelper::log('Update Saldo Awal', $deskripsi);

        return redirect()->route('arus_kas.index')
            ->with('success', 'Saldo awal kas berhasil diperbarui')
            ->with('info', 'Perubahan: Rp '.$jumlahSebelumnya.' → Rp '.$jumlahBaru);
    }
}