<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JurnalDetail;
use PDF;

class PerubahanModalController extends Controller
{
    public function index(Request $request)
    {
        // Ambil parameter tahun dari request, default tahun sekarang
        $tahun = $request->input('tahun', date('Y'));

        // Query data jurnal details dengan filter tahun
        $query = JurnalDetail::with('jurnal')
            ->join('jurnals', 'jurnal_details.jurnal_id', '=', 'jurnals.id')
            ->select('jurnal_details.*')
            ->whereYear('jurnals.tanggal', $tahun);

        $jurnalDetails = $query->get();

        // ==================== PENYERTAAN MODAL ====================
        // Penyertaan Modal Awal
        $penyertaanModalDesaAwal = $this->hitungTotalAkun($jurnalDetails, '3.1.01.02');
        $penyertaanModalMasyarakatAwal = $this->hitungTotalAkun($jurnalDetails, '3.1.02.02');
        
        // Penambahan Investasi periode berjalan
        $penyertaanModalDesa = $this->hitungTotalAkun($jurnalDetails, '3.1.01.01');
        $penyertaanModalMasyarakat = $this->hitungTotalAkun($jurnalDetails, '3.1.02.01');
        
        $penyertaanModalAkhir = $penyertaanModalDesaAwal + $penyertaanModalMasyarakatAwal + 
                               $penyertaanModalDesa + $penyertaanModalMasyarakat;

        // ==================== SALDO LABA ====================
        $saldoLabaTidakDicadangkan = $this->hitungTotalAkun($jurnalDetails, '3.3.01');
        $saldoLabaDicadangkan = $this->hitungTotalAkun($jurnalDetails, '3.3.02');
        
        // Laba (Rugi) periode berjalan dari Laba Rugi Controller
        $labaRugiPeriodeBerjalan = $this->hitungLabaRugiBersihSebelumBagiHasil($jurnalDetails);
        
        // Bagi Hasil Penyertaan
        $bagiHasilModalDesa = $this->hitungTotalAkun($jurnalDetails, '3.2.01.01');
        $bagiHasilModalMasyarakat = $this->hitungTotalAkun($jurnalDetails, '3.2.02.01');
        
        $saldoLabaAkhir = $saldoLabaTidakDicadangkan + $saldoLabaDicadangkan + 
                         $labaRugiPeriodeBerjalan - $bagiHasilModalDesa - $bagiHasilModalMasyarakat;

        // Hitung Ekuitas Akhir
        $ekuitasAkhir = $saldoLabaAkhir + $penyertaanModalAkhir;

        return view('perubahan_modal.index', compact(
            'penyertaanModalDesaAwal', 'penyertaanModalMasyarakatAwal',
            'penyertaanModalDesa', 'penyertaanModalMasyarakat', 'penyertaanModalAkhir',
            'saldoLabaTidakDicadangkan', 'saldoLabaDicadangkan', 'labaRugiPeriodeBerjalan',
            'bagiHasilModalDesa', 'bagiHasilModalMasyarakat', 'saldoLabaAkhir', 
            'ekuitasAkhir', 'tahun'
        ));
    }

    public function exportPDF(Request $request)
    {
        // Ambil parameter tahun dari request, default tahun sekarang
        $tahun = $request->input('tahun', date('Y'));

        // Query data jurnal details dengan filter tahun
        $query = JurnalDetail::with('jurnal')
            ->join('jurnals', 'jurnal_details.jurnal_id', '=', 'jurnals.id')
            ->select('jurnal_details.*')
            ->whereYear('jurnals.tanggal', $tahun);

        $jurnalDetails = $query->get();

        // Hitung semua komponen perubahan modal
        $penyertaanModalDesaAwal = $this->hitungTotalAkun($jurnalDetails, '3.1.01');
        $penyertaanModalMasyarakatAwal = $this->hitungTotalAkun($jurnalDetails, '3.1.02');
        $penyertaanModalDesa = $this->hitungTotalAkun($jurnalDetails, '3.1.01.01');
        $penyertaanModalMasyarakat = $this->hitungTotalAkun($jurnalDetails, '3.1.02.01');
        $penyertaanModalAkhir = $penyertaanModalDesaAwal + $penyertaanModalMasyarakatAwal + 
                               $penyertaanModalDesa + $penyertaanModalMasyarakat;

        $saldoLabaTidakDicadangkan = $this->hitungTotalAkun($jurnalDetails, '3.3.01');
        $saldoLabaDicadangkan = $this->hitungTotalAkun($jurnalDetails, '3.3.02');
        $labaRugiPeriodeBerjalan = $this->hitungLabaRugiBersihSebelumBagiHasil($jurnalDetails);
        $bagiHasilModalDesa = $this->hitungTotalAkun($jurnalDetails, '3.2.01.01');
        $bagiHasilModalMasyarakat = $this->hitungTotalAkun($jurnalDetails, '3.2.02.01');
        $saldoLabaAkhir = $saldoLabaTidakDicadangkan + $saldoLabaDicadangkan + 
                         $labaRugiPeriodeBerjalan - $bagiHasilModalDesa - $bagiHasilModalMasyarakat;
        $ekuitasAkhir = $saldoLabaAkhir + $penyertaanModalAkhir;

        $pdf = PDF::loadView('perubahan_modal.pdf', compact(
            'penyertaanModalDesaAwal', 'penyertaanModalMasyarakatAwal',
            'penyertaanModalDesa', 'penyertaanModalMasyarakat', 'penyertaanModalAkhir',
            'saldoLabaTidakDicadangkan', 'saldoLabaDicadangkan', 'labaRugiPeriodeBerjalan',
            'bagiHasilModalDesa', 'bagiHasilModalMasyarakat', 'saldoLabaAkhir', 
            'ekuitasAkhir', 'tahun'
        ));

        return $pdf->download('laporan_perubahan_modal_'.$tahun.'.pdf');
    }

    /**
     * Menghitung total akun berdasarkan kode akun
     * 
     * @param \Illuminate\Support\Collection $jurnalDetails
     * @param string $kodeAkun
     * @return float
     */
    private function hitungTotalAkun($jurnalDetails, $kodeAkun)
    {
        $totalDebit = $jurnalDetails->filter(function ($detail) use ($kodeAkun) {
            return $detail->tipe === 'debit' && strpos($detail->akun, $kodeAkun) === 0;
        })->sum('jumlah');

        $totalKredit = $jurnalDetails->filter(function ($detail) use ($kodeAkun) {
            return $detail->tipe === 'kredit' && strpos($detail->akun, $kodeAkun) === 0;
        })->sum('jumlah');

        // Untuk ekuitas (3.x.x.x), kredit menambah dan debit mengurangi
        if (strpos($kodeAkun, '3.') === 0) {
            return $totalKredit - $totalDebit;
        }
        // Default: debit menambah, kredit mengurangi
        else {
            return $totalDebit - $totalKredit;
        }
    }

    /**
     * Menghitung Laba (Rugi) Bersih Sebelum Bagi Hasil
     * 
     * @param \Illuminate\Support\Collection $jurnalDetails
     * @return float
     */
    private function hitungLabaRugiBersihSebelumBagiHasil($jurnalDetails)
    {
        // Hitung total pendapatan (akun 4.x.x.x)
        $totalPendapatan = $jurnalDetails->filter(function ($detail) {
            return $detail->tipe === 'kredit' && strpos($detail->akun, '4.') === 0;
        })->sum('jumlah') - 
        $jurnalDetails->filter(function ($detail) {
            return $detail->tipe === 'debit' && strpos($detail->akun, '4.') === 0;
        })->sum('jumlah');

        // Hitung total beban (akun 5.x.x.x, 6.x.x.x)
        $totalBeban = $jurnalDetails->filter(function ($detail) {
            return $detail->tipe === 'debit' && (strpos($detail->akun, '5.') === 0 || strpos($detail->akun, '6.') === 0);
        })->sum('jumlah') - 
        $jurnalDetails->filter(function ($detail) {
            return $detail->tipe === 'kredit' && (strpos($detail->akun, '5.') === 0 || strpos($detail->akun, '6.') === 0);
        })->sum('jumlah');

        $labaOperasi = $totalPendapatan - $totalBeban;

        // Hitung pendapatan lain-lain (akun 7.1.x.x)
        $pendapatanLain = $jurnalDetails->filter(function ($detail) {
            return $detail->tipe === 'kredit' && strpos($detail->akun, '7.1.') === 0;
        })->sum('jumlah') - 
        $jurnalDetails->filter(function ($detail) {
            return $detail->tipe === 'debit' && strpos($detail->akun, '7.1.') === 0;
        })->sum('jumlah');

        // Hitung beban lain-lain (akun 7.2.x.x)
        $bebanLain = $jurnalDetails->filter(function ($detail) {
            return $detail->tipe === 'debit' && strpos($detail->akun, '7.2.') === 0;
        })->sum('jumlah') - 
        $jurnalDetails->filter(function ($detail) {
            return $detail->tipe === 'kredit' && strpos($detail->akun, '7.2.') === 0;
        })->sum('jumlah');

        // Hitung beban pajak (akun 7.3.x.x)
        $bebanPajak = $jurnalDetails->filter(function ($detail) {
            return $detail->tipe === 'debit' && strpos($detail->akun, '7.3.') === 0;
        })->sum('jumlah') - 
        $jurnalDetails->filter(function ($detail) {
            return $detail->tipe === 'kredit' && strpos($detail->akun, '7.3.') === 0;
        })->sum('jumlah');

        return $labaOperasi + $pendapatanLain - $bebanLain - $bebanPajak;
    }
    public function hitungEkuitasAkhir(Request $request)
{
    $tahun = $request->input('tahun', date('Y'));

    $query = JurnalDetail::with('jurnal')
        ->join('jurnals', 'jurnal_details.jurnal_id', '=', 'jurnals.id')
        ->select('jurnal_details.*')
        ->whereYear('jurnals.tanggal', $tahun);

    $jurnalDetails = $query->get();

    // Hitung komponen ekuitas
    $penyertaanModalDesaAwal = $this->hitungTotalAkun($jurnalDetails, '3.1.01.02');
    $penyertaanModalMasyarakatAwal = $this->hitungTotalAkun($jurnalDetails, '3.1.02.02');
    $penyertaanModalDesa = $this->hitungTotalAkun($jurnalDetails, '3.1.01.01');
    $penyertaanModalMasyarakat = $this->hitungTotalAkun($jurnalDetails, '3.1.02.01');
    
    $penyertaanModalAkhir = $penyertaanModalDesaAwal + $penyertaanModalMasyarakatAwal + 
                           $penyertaanModalDesa + $penyertaanModalMasyarakat;

    $saldoLabaTidakDicadangkan = $this->hitungTotalAkun($jurnalDetails, '3.3.01');
    $saldoLabaDicadangkan = $this->hitungTotalAkun($jurnalDetails, '3.3.02');
    $labaRugiPeriodeBerjalan = $this->hitungLabaRugiBersihSebelumBagiHasil($jurnalDetails);
    $bagiHasilModalDesa = $this->hitungTotalAkun($jurnalDetails, '3.2.01.01');
    $bagiHasilModalMasyarakat = $this->hitungTotalAkun($jurnalDetails, '3.2.02.01');
    
    $saldoLabaAkhir = $saldoLabaTidakDicadangkan + $saldoLabaDicadangkan + 
                     $labaRugiPeriodeBerjalan - $bagiHasilModalDesa - $bagiHasilModalMasyarakat;

    return $saldoLabaAkhir + $penyertaanModalAkhir;
}
}