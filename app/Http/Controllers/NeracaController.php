<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurnal;
use App\Models\JurnalDetail;
use PDF;

class NeracaController extends Controller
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

        // Hitung komponen Aset Lancar
        $kas = $this->hitungTotalAkun($jurnalDetails, '1.1.01');
        $setaraKas = $this->hitungTotalAkun($jurnalDetails, '1.1.02');
        $piutang = $this->hitungTotalAkun($jurnalDetails, '1.1.03');
        $penyisihanPiutang = $this->hitungTotalAkun($jurnalDetails, '1.1.04');
        $persediaan = $this->hitungTotalAkun($jurnalDetails, '1.1.05');
        $perlengkapan = $this->hitungTotalAkun($jurnalDetails, '1.1.06');
        $pembayaranDimuka = $this->hitungTotalAkun($jurnalDetails, '1.1.07');
        $asetLancarLainnya = $this->hitungTotalAkun($jurnalDetails, '1.1.98');
        $rkPusat = $this->hitungTotalAkun($jurnalDetails, '1.1.99');
        
        $totalAsetLancar = $kas + $setaraKas + $piutang + $penyisihanPiutang + 
                          $persediaan + $perlengkapan + $pembayaranDimuka + 
                          $asetLancarLainnya + $rkPusat;

        // Hitung komponen Investasi
        $investasi = $this->hitungTotalAkun($jurnalDetails, '1.2.01');
        $totalInvestasi = $investasi;

        // Hitung komponen Aset Tetap
        $tanah = $this->hitungTotalAkun($jurnalDetails, '1.3.01');
        $kendaraan = $this->hitungTotalAkun($jurnalDetails, '1.3.02');
        $peralatanMesin = $this->hitungTotalAkun($jurnalDetails, '1.3.03');
        $meubelair = $this->hitungTotalAkun($jurnalDetails, '1.3.04');
        $gedungBangunan = $this->hitungTotalAkun($jurnalDetails, '1.3.05');
        $konstruksiPengerjaan = $this->hitungTotalAkun($jurnalDetails, '1.3.06');
        $akumulasiPenyusutan = $this->hitungTotalAkun($jurnalDetails, '1.3.07');
        $asetTetapLainnya = $this->hitungTotalAkun($jurnalDetails, '1.3.99');
        
        $totalAsetTetap = $tanah + $kendaraan + $peralatanMesin + $meubelair + 
                         $gedungBangunan + $konstruksiPengerjaan + 
                         $akumulasiPenyusutan + $asetTetapLainnya;

        // Hitung komponen Aset Tidak Berwujud
        $asetTakBerwujud = $this->hitungTotalAkun($jurnalDetails, '1.4.01');
        $amortisasiAsetTakBerwujud = $this->hitungTotalAkun($jurnalDetails, '1.4.02');
        $totalAsetTakBerwujud = $asetTakBerwujud + $amortisasiAsetTakBerwujud;

        // Hitung komponen Aset Lain-lain
        $asetLainLain = $this->hitungTotalAkun($jurnalDetails, '1.9.01');
        $akumPenyusutanAsetLain = $this->hitungTotalAkun($jurnalDetails, '1.9.02');
        $totalAsetLainLain = $asetLainLain + $akumPenyusutanAsetLain;

        // Total Aset
        $totalAset = $totalAsetLancar + $totalInvestasi + $totalAsetTetap + 
                    $totalAsetTakBerwujud + $totalAsetLainLain;

        // Hitung komponen Kewajiban Jangka Pendek
        $utangUsaha = $this->hitungTotalAkun($jurnalDetails, '2.1.01');
        $utangPajak = $this->hitungTotalAkun($jurnalDetails, '2.1.02');
        $utangGajiTunjangan = $this->hitungTotalAkun($jurnalDetails, '2.1.03');
        $utangUtilitas = $this->hitungTotalAkun($jurnalDetails, '2.1.04');
        $utangPihakKetigaJkPendek = $this->hitungTotalAkun($jurnalDetails, '2.1.05');
        $utangJangkaPendekLainnya = $this->hitungTotalAkun($jurnalDetails, '2.1.99');
        
        $totalKewajibanJangkaPendek = $utangUsaha + $utangPajak + $utangGajiTunjangan + 
                                     $utangUtilitas + $utangPihakKetigaJkPendek + 
                                     $utangJangkaPendekLainnya;

        // Hitung komponen Kewajiban Jangka Panjang
        $utangBank = $this->hitungTotalAkun($jurnalDetails, '2.2.01');
        $utangPihakKetigaJkPanjang = $this->hitungTotalAkun($jurnalDetails, '2.2.02');
        $utangJangkaPanjangLainnya = $this->hitungTotalAkun($jurnalDetails, '2.2.99');
        
        $totalKewajibanJangkaPanjang = $utangBank + $utangPihakKetigaJkPanjang + 
                                      $utangJangkaPanjangLainnya;

        // Total Kewajiban
        $totalKewajiban = $totalKewajibanJangkaPendek + $totalKewajibanJangkaPanjang;

        // Hitung komponen Ekuitas
        $perubahanModal = new PerubahanModalController();
$ekuitasAkhir = $perubahanModal->hitungEkuitasAkhir($request);

        $rkUnitUsaha = $this->hitungTotalAkun($jurnalDetails, '3.8.99');
        $totalEkuitas = $ekuitasAkhir + $rkUnitUsaha;

        // Total Kewajiban dan Ekuitas
        $totalKewajibanDanEkuitas = $totalKewajiban + $totalEkuitas;

        return view('neraca.index', compact(
            'kas', 'setaraKas', 'piutang', 'penyisihanPiutang', 'persediaan', 
            'perlengkapan', 'pembayaranDimuka', 'asetLancarLainnya', 'rkPusat', 'totalAsetLancar',
            'investasi', 'totalInvestasi',
            'tanah', 'kendaraan', 'peralatanMesin', 'meubelair', 'gedungBangunan',
            'konstruksiPengerjaan', 'akumulasiPenyusutan', 'asetTetapLainnya', 'totalAsetTetap',
            'asetTakBerwujud', 'amortisasiAsetTakBerwujud', 'totalAsetTakBerwujud',
            'asetLainLain', 'akumPenyusutanAsetLain', 'totalAsetLainLain', 'totalAset',
            'utangUsaha', 'utangPajak', 'utangGajiTunjangan', 'utangUtilitas', 
            'utangPihakKetigaJkPendek', 'utangJangkaPendekLainnya', 'totalKewajibanJangkaPendek',
            'utangBank', 'utangPihakKetigaJkPanjang', 'utangJangkaPanjangLainnya', 'totalKewajibanJangkaPanjang',
            'totalKewajiban', 'ekuitasAkhir', 'rkUnitUsaha', 'totalEkuitas', 'totalKewajibanDanEkuitas',
            'tahun'
        ));
    }

    public function exportPDF(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));

        $query = JurnalDetail::with('jurnal')
            ->join('jurnals', 'jurnal_details.jurnal_id', '=', 'jurnals.id')
            ->select('jurnal_details.*')
            ->whereYear('jurnals.tanggal', $tahun);

        $jurnalDetails = $query->get();

        // Hitung semua komponen neraca
        $kas = $this->hitungTotalAkun($jurnalDetails, '1.1.01');
        $setaraKas = $this->hitungTotalAkun($jurnalDetails, '1.1.02');
        $piutang = $this->hitungTotalAkun($jurnalDetails, '1.1.03');
        $penyisihanPiutang = $this->hitungTotalAkun($jurnalDetails, '1.1.04');
        $persediaan = $this->hitungTotalAkun($jurnalDetails, '1.1.05');
        $perlengkapan = $this->hitungTotalAkun($jurnalDetails, '1.1.06');
        $pembayaranDimuka = $this->hitungTotalAkun($jurnalDetails, '1.1.07');
        $asetLancarLainnya = $this->hitungTotalAkun($jurnalDetails, '1.1.98');
        $rkPusat = $this->hitungTotalAkun($jurnalDetails, '1.1.99');
        
        $totalAsetLancar = $kas + $setaraKas + $piutang + $penyisihanPiutang + 
                          $persediaan + $perlengkapan + $pembayaranDimuka + 
                          $asetLancarLainnya + $rkPusat;

        $investasi = $this->hitungTotalAkun($jurnalDetails, '1.2.01');
        $totalInvestasi = $investasi;

        $tanah = $this->hitungTotalAkun($jurnalDetails, '1.3.01');
        $kendaraan = $this->hitungTotalAkun($jurnalDetails, '1.3.02');
        $peralatanMesin = $this->hitungTotalAkun($jurnalDetails, '1.3.03');
        $meubelair = $this->hitungTotalAkun($jurnalDetails, '1.3.04');
        $gedungBangunan = $this->hitungTotalAkun($jurnalDetails, '1.3.05');
        $konstruksiPengerjaan = $this->hitungTotalAkun($jurnalDetails, '1.3.06');
        $akumulasiPenyusutan = $this->hitungTotalAkun($jurnalDetails, '1.3.07');
        $asetTetapLainnya = $this->hitungTotalAkun($jurnalDetails, '1.3.99');
        
        $totalAsetTetap = $tanah + $kendaraan + $peralatanMesin + $meubelair + 
                         $gedungBangunan + $konstruksiPengerjaan + 
                         $akumulasiPenyusutan + $asetTetapLainnya;

        $asetTakBerwujud = $this->hitungTotalAkun($jurnalDetails, '1.4.01');
        $amortisasiAsetTakBerwujud = $this->hitungTotalAkun($jurnalDetails, '1.4.02');
        $totalAsetTakBerwujud = $asetTakBerwujud + $amortisasiAsetTakBerwujud;

        $asetLainLain = $this->hitungTotalAkun($jurnalDetails, '1.9.01');
        $akumPenyusutanAsetLain = $this->hitungTotalAkun($jurnalDetails, '1.9.02');
        $totalAsetLainLain = $asetLainLain + $akumPenyusutanAsetLain;

        $totalAset = $totalAsetLancar + $totalInvestasi + $totalAsetTetap + 
                    $totalAsetTakBerwujud + $totalAsetLainLain;

        $utangUsaha = $this->hitungTotalAkun($jurnalDetails, '2.1.01');
        $utangPajak = $this->hitungTotalAkun($jurnalDetails, '2.1.02');
        $utangGajiTunjangan = $this->hitungTotalAkun($jurnalDetails, '2.1.03');
        $utangUtilitas = $this->hitungTotalAkun($jurnalDetails, '2.1.04');
        $utangPihakKetigaJkPendek = $this->hitungTotalAkun($jurnalDetails, '2.1.05');
        $utangJangkaPendekLainnya = $this->hitungTotalAkun($jurnalDetails, '2.1.99');
        
        $totalKewajibanJangkaPendek = $utangUsaha + $utangPajak + $utangGajiTunjangan + 
                                     $utangUtilitas + $utangPihakKetigaJkPendek + 
                                     $utangJangkaPendekLainnya;

        $utangBank = $this->hitungTotalAkun($jurnalDetails, '2.2.01');
        $utangPihakKetigaJkPanjang = $this->hitungTotalAkun($jurnalDetails, '2.2.02');
        $utangJangkaPanjangLainnya = $this->hitungTotalAkun($jurnalDetails, '2.2.99');
        
        $totalKewajibanJangkaPanjang = $utangBank + $utangPihakKetigaJkPanjang + 
                                      $utangJangkaPanjangLainnya;

        $totalKewajiban = $totalKewajibanJangkaPendek + $totalKewajibanJangkaPanjang;

        $ekuitasAkhir = $totalAset - $totalKewajiban;
        $rkUnitUsaha = $this->hitungTotalAkun($jurnalDetails, '3.8.99');
        $totalEkuitas = $ekuitasAkhir + $rkUnitUsaha;

        $totalKewajibanDanEkuitas = $totalKewajiban + $totalEkuitas;

        $pdf = PDF::loadView('neraca.pdf', compact(
            'kas', 'setaraKas', 'piutang', 'penyisihanPiutang', 'persediaan', 
            'perlengkapan', 'pembayaranDimuka', 'asetLancarLainnya', 'rkPusat', 'totalAsetLancar',
            'investasi', 'totalInvestasi',
            'tanah', 'kendaraan', 'peralatanMesin', 'meubelair', 'gedungBangunan',
            'konstruksiPengerjaan', 'akumulasiPenyusutan', 'asetTetapLainnya', 'totalAsetTetap',
            'asetTakBerwujud', 'amortisasiAsetTakBerwujud', 'totalAsetTakBerwujud',
            'asetLainLain', 'akumPenyusutanAsetLain', 'totalAsetLainLain', 'totalAset',
            'utangUsaha', 'utangPajak', 'utangGajiTunjangan', 'utangUtilitas', 
            'utangPihakKetigaJkPendek', 'utangJangkaPendekLainnya', 'totalKewajibanJangkaPendek',
            'utangBank', 'utangPihakKetigaJkPanjang', 'utangJangkaPanjangLainnya', 'totalKewajibanJangkaPanjang',
            'totalKewajiban', 'ekuitasAkhir', 'rkUnitUsaha', 'totalEkuitas', 'totalKewajibanDanEkuitas',
            'tahun'
        ));

        return $pdf->download('laporan_neraca_'.$tahun.'.pdf');
    }

    private function hitungTotalAkun($jurnalDetails, $kodeAkun)
    {
        $totalDebit = $jurnalDetails->filter(function ($detail) use ($kodeAkun) {
            return $detail->tipe === 'debit' && strpos($detail->akun, $kodeAkun) === 0;
        })->sum('jumlah');

        $totalKredit = $jurnalDetails->filter(function ($detail) use ($kodeAkun) {
            return $detail->tipe === 'kredit' && strpos($detail->akun, $kodeAkun) === 0;
        })->sum('jumlah');

        // Untuk akun kewajiban (dimulai dengan 2.), gunakan kredit - debit
        if (strpos($kodeAkun, '2.') === 0) {
            return $totalKredit - $totalDebit;
        }
        
        // Untuk akun kontra (penyisihan, akumulasi, amortisasi) yang dimulai dengan 1.x.0y (y genap)
        // Contoh: 1.1.04 (penyisihan piutang), 1.3.07 (akumulasi penyusutan)
        if (strpos($kodeAkun, '1.') === 0 && substr($kodeAkun, -1) % 2 == 0) {
            return $totalKredit - $totalDebit;
        }
        
        // Default untuk asset dan lainnya: debit - kredit
        return $totalDebit - $totalKredit;
    }
}