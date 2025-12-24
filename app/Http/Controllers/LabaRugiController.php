<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JurnalDetail;
use PDF;

class LabaRugiController extends Controller
{
    public function index(Request $request)
    {
        // Ambil parameter tahun dan bulan dari request
        $tahun = $request->input('tahun', date('Y'));
        $bulan = $request->input('bulan');

        // Query data jurnal details dengan filter tahun
        $query = JurnalDetail::with('jurnal')
            ->join('jurnals', 'jurnal_details.jurnal_id', '=', 'jurnals.id')
            ->select('jurnal_details.*')
            ->whereYear('jurnals.tanggal', $tahun);

        // Filter berdasarkan bulan jika ada
        if ($bulan) {
            $query->whereMonth('jurnals.tanggal', $bulan);
        }

        $jurnalDetails = $query->get();

        // ==================== PENDAPATAN ====================
        // Pendapatan Jasa
        $pendapatanWisata = $this->hitungTotalAkun($jurnalDetails, '4.1.01');
        $pendapatanAirBersih = $this->hitungTotalAkun($jurnalDetails, '4.1.02');
        $pendapatanSampah = $this->hitungTotalAkun($jurnalDetails, '4.1.03');
        $pendapatanSewa = $this->hitungTotalAkun($jurnalDetails, '4.1.04');
        $pendapatanJasaPelayanan = $this->hitungTotalAkun($jurnalDetails, '4.1.05');
        $pendapatanTransportasi = $this->hitungTotalAkun($jurnalDetails, '4.1.06');
        $pendapatanParkir = $this->hitungTotalAkun($jurnalDetails, '4.1.07');
        $pendapatanSimpanPinjam = $this->hitungTotalAkun($jurnalDetails, '4.1.08');
        $pendapatanPelatihan = $this->hitungTotalAkun($jurnalDetails, '4.1.09');
        $pendapatanPenginapan = $this->hitungTotalAkun($jurnalDetails, '4.1.10');
        $pendapatanKomisi = $this->hitungTotalAkun($jurnalDetails, '4.1.11');

        $totalPendapatanJasa = $pendapatanWisata + $pendapatanAirBersih + $pendapatanSampah + 
                              $pendapatanSewa + $pendapatanJasaPelayanan + $pendapatanTransportasi + 
                              $pendapatanParkir + $pendapatanSimpanPinjam + $pendapatanPelatihan + 
                              $pendapatanPenginapan + $pendapatanKomisi;

        // Pendapatan Penjualan
        $pendapatanBarangDagangan = $this->hitungTotalAkun($jurnalDetails, '4.2.01');
        $pendapatanBarangJadi = $this->hitungTotalAkun($jurnalDetails, '4.3.01');

        // Total Pendapatan
        $totalPendapatan = $totalPendapatanJasa + $pendapatanBarangDagangan + $pendapatanBarangJadi;

        // ==================== HARGA POKOK PENJUALAN ====================
        $hppBarangDagangan = $this->hitungTotalAkun($jurnalDetails, '5.1.01');
        $hppBarangJadi = $this->hitungTotalAkun($jurnalDetails, '5.2.01');
        $totalHPP = $hppBarangDagangan + $hppBarangJadi;

        // Laba Kotor
        $labaKotor = $totalPendapatan - $totalHPP;

        // ==================== BEBAN OPERASIONAL ====================
        // Beban Administrasi dan Umum
        $bebanPegawaiAdum = $this->hitungTotalAkun($jurnalDetails, '6.1.01');
        $bebanPerlengkapan = $this->hitungTotalAkun($jurnalDetails, '6.1.02');
        $bebanPemeliharaan = $this->hitungTotalAkun($jurnalDetails, '6.1.03');
        $bebanUtilitas = $this->hitungTotalAkun($jurnalDetails, '6.1.04');
        $bebanSewaAsuransi = $this->hitungTotalAkun($jurnalDetails, '6.1.05');
        $bebanKebersihanKeamanan = $this->hitungTotalAkun($jurnalDetails, '6.1.06');
        $bebanPenyusutan = $this->hitungTotalAkun($jurnalDetails, '6.1.07');
        $bebanAdmLainnya = $this->hitungTotalAkun($jurnalDetails, '6.1.99');
        $totalBebanAdm = $bebanPegawaiAdum + $bebanPerlengkapan + $bebanPemeliharaan + $bebanUtilitas +
                         $bebanSewaAsuransi + $bebanKebersihanKeamanan + $bebanPenyusutan + $bebanAdmLainnya;

        // Beban Operasional
        $bebanPegawaiOperasional = $this->hitungTotalAkun($jurnalDetails, '6.2.01');
        $bebanPemeliharaanOperasional = $this->hitungTotalAkun($jurnalDetails, '6.2.02');
        $bebanKeamananOperasional = $this->hitungTotalAkun($jurnalDetails, '6.2.03');
        $bebanOperasionalLainnya = $this->hitungTotalAkun($jurnalDetails, '6.2.99');
        $totalBebanOperasional = $bebanPegawaiOperasional + $bebanPemeliharaanOperasional + 
                                 $bebanKeamananOperasional + $bebanOperasionalLainnya;

        // Beban Pemasaran
        $bebanPegawaiPemasaran = $this->hitungTotalAkun($jurnalDetails, '6.3.01');
        $bebanIklanPromosi = $this->hitungTotalAkun($jurnalDetails, '6.3.02');
        $bebanPemasaranLainnya = $this->hitungTotalAkun($jurnalDetails, '6.3.99');
        $totalBebanPemasaran = $bebanPegawaiPemasaran + $bebanIklanPromosi + $bebanPemasaranLainnya;

        // Total Beban
        $totalBeban = $totalBebanAdm + $totalBebanOperasional + $totalBebanPemasaran;

        // Laba Operasi
        $labaOperasi = $labaKotor - $totalBeban;

        // ==================== PENDAPATAN DAN BEBAN LAIN-LAIN ====================
        // Pendapatan Lain-lain
        $pendapatanBank = $this->hitungTotalAkun($jurnalDetails, '7.1.01');
        $pendapatanBantuan = $this->hitungTotalAkun($jurnalDetails, '7.1.02');
        $pendapatanDividen = $this->hitungTotalAkun($jurnalDetails, '7.1.03');
        $pendapatanDenda = $this->hitungTotalAkun($jurnalDetails, '7.1.04');
        $pendapatanIklan = $this->hitungTotalAkun($jurnalDetails, '7.1.05');
        $pendapatanLainnya = $this->hitungTotalAkun($jurnalDetails, '7.1.99');
        $totalPendapatanLain = $pendapatanBank + $pendapatanBantuan + $pendapatanDividen + 
                               $pendapatanDenda + $pendapatanIklan + $pendapatanLainnya;

        // Beban Lain-lain
        $bebanBank = $this->hitungTotalAkun($jurnalDetails, '7.2.01');
        $bebanBunga = $this->hitungTotalAkun($jurnalDetails, '7.2.02');
        $bebanDenda = $this->hitungTotalAkun($jurnalDetails, '7.2.03');
        $bebanLainnya = $this->hitungTotalAkun($jurnalDetails, '7.2.99');
        $totalBebanLain = $bebanBank + $bebanBunga + $bebanDenda + $bebanLainnya;

        // Beban Pajak
        $bebanPajak = $this->hitungTotalAkun($jurnalDetails, '7.3.01');

        $totalPendapatanBebanLain = $totalPendapatanLain - $totalBebanLain - $bebanPajak;

        // Laba Bersih Sebelum Bagi Hasil
        $labaBersihSebelumBagiHasil = $labaOperasi + $totalPendapatanBebanLain;

        // Bagi Hasil ke Pemilik
        $bagiHasil = $this->hitungTotalAkun($jurnalDetails, '3.2.01');

        // Laba Bersih Setelah Bagi Hasil
        $labaBersihSetelahBagiHasil = $labaBersihSebelumBagiHasil - $bagiHasil;

        return view('laba_rugi.index', compact(
            'pendapatanWisata', 'pendapatanAirBersih', 'pendapatanSampah', 'pendapatanSewa',
            'pendapatanJasaPelayanan', 'pendapatanTransportasi', 'pendapatanParkir',
            'pendapatanSimpanPinjam', 'pendapatanPelatihan', 'pendapatanPenginapan',
            'pendapatanKomisi', 'totalPendapatanJasa', 'pendapatanBarangDagangan',
            'pendapatanBarangJadi', 'totalPendapatan', 'hppBarangDagangan', 'hppBarangJadi',
            'totalHPP', 'labaKotor', 'bebanPegawaiAdum', 'bebanPerlengkapan', 'bebanPemeliharaan',
            'bebanUtilitas', 'bebanSewaAsuransi', 'bebanKebersihanKeamanan', 'bebanPenyusutan',
            'bebanAdmLainnya', 'totalBebanAdm', 'bebanPegawaiOperasional', 'bebanPemeliharaanOperasional',
            'bebanKeamananOperasional', 'bebanOperasionalLainnya', 'totalBebanOperasional',
            'bebanPegawaiPemasaran', 'bebanIklanPromosi', 'bebanPemasaranLainnya', 'totalBebanPemasaran',
            'totalBeban', 'labaOperasi', 'pendapatanBank', 'pendapatanBantuan', 'pendapatanDividen',
            'pendapatanDenda', 'pendapatanIklan', 'pendapatanLainnya', 'totalPendapatanLain',
            'bebanBank', 'bebanBunga', 'bebanDenda', 'bebanLainnya', 'totalBebanLain', 'bebanPajak',
            'totalPendapatanBebanLain', 'labaBersihSebelumBagiHasil', 'bagiHasil', 'labaBersihSetelahBagiHasil',
            'tahun', 'bulan'
        ));
    }

    public function exportPDF(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $bulan = $request->input('bulan');

        $query = JurnalDetail::with('jurnal')
            ->join('jurnals', 'jurnal_details.jurnal_id', '=', 'jurnals.id')
            ->select('jurnal_details.*')
            ->whereYear('jurnals.tanggal', $tahun);

        if ($bulan) {
            $query->whereMonth('jurnals.tanggal', $bulan);
        }

        $jurnalDetails = $query->get();

        // Hitung semua komponen laba rugi
        $pendapatanWisata = $this->hitungTotalAkun($jurnalDetails, '4.1.01');
        $pendapatanAirBersih = $this->hitungTotalAkun($jurnalDetails, '4.1.02');
        $pendapatanSampah = $this->hitungTotalAkun($jurnalDetails, '4.1.03');
        $pendapatanSewa = $this->hitungTotalAkun($jurnalDetails, '4.1.04');
        $pendapatanJasaPelayanan = $this->hitungTotalAkun($jurnalDetails, '4.1.05');
        $pendapatanTransportasi = $this->hitungTotalAkun($jurnalDetails, '4.1.06');
        $pendapatanParkir = $this->hitungTotalAkun($jurnalDetails, '4.1.07');
        $pendapatanSimpanPinjam = $this->hitungTotalAkun($jurnalDetails, '4.1.08');
        $pendapatanPelatihan = $this->hitungTotalAkun($jurnalDetails, '4.1.09');
        $pendapatanPenginapan = $this->hitungTotalAkun($jurnalDetails, '4.1.10');
        $pendapatanKomisi = $this->hitungTotalAkun($jurnalDetails, '4.1.11');

        $totalPendapatanJasa = $pendapatanWisata + $pendapatanAirBersih + $pendapatanSampah + 
                              $pendapatanSewa + $pendapatanJasaPelayanan + $pendapatanTransportasi + 
                              $pendapatanParkir + $pendapatanSimpanPinjam + $pendapatanPelatihan + 
                              $pendapatanPenginapan + $pendapatanKomisi;

        $pendapatanBarangDagangan = $this->hitungTotalAkun($jurnalDetails, '4.2.01');
        $pendapatanBarangJadi = $this->hitungTotalAkun($jurnalDetails, '4.3.01');
        $totalPendapatan = $totalPendapatanJasa + $pendapatanBarangDagangan + $pendapatanBarangJadi;

        $hppBarangDagangan = $this->hitungTotalAkun($jurnalDetails, '5.1.01');
        $hppBarangJadi = $this->hitungTotalAkun($jurnalDetails, '5.2.01');
        $totalHPP = $hppBarangDagangan + $hppBarangJadi;
        $labaKotor = $totalPendapatan - $totalHPP;

        $bebanPegawaiAdum = $this->hitungTotalAkun($jurnalDetails, '6.1.01');
        $bebanPerlengkapan = $this->hitungTotalAkun($jurnalDetails, '6.1.02');
        $bebanPemeliharaan = $this->hitungTotalAkun($jurnalDetails, '6.1.03');
        $bebanUtilitas = $this->hitungTotalAkun($jurnalDetails, '6.1.04');
        $bebanSewaAsuransi = $this->hitungTotalAkun($jurnalDetails, '6.1.05');
        $bebanKebersihanKeamanan = $this->hitungTotalAkun($jurnalDetails, '6.1.06');
        $bebanPenyusutan = $this->hitungTotalAkun($jurnalDetails, '6.1.07');
        $bebanAdmLainnya = $this->hitungTotalAkun($jurnalDetails, '6.1.99');
        $totalBebanAdm = $bebanPegawaiAdum + $bebanPerlengkapan + $bebanPemeliharaan + $bebanUtilitas +
                         $bebanSewaAsuransi + $bebanKebersihanKeamanan + $bebanPenyusutan + $bebanAdmLainnya;

        $bebanPegawaiOperasional = $this->hitungTotalAkun($jurnalDetails, '6.2.01');
        $bebanPemeliharaanOperasional = $this->hitungTotalAkun($jurnalDetails, '6.2.02');
        $bebanKeamananOperasional = $this->hitungTotalAkun($jurnalDetails, '6.2.03');
        $bebanOperasionalLainnya = $this->hitungTotalAkun($jurnalDetails, '6.2.99');
        $totalBebanOperasional = $bebanPegawaiOperasional + $bebanPemeliharaanOperasional + 
                                 $bebanKeamananOperasional + $bebanOperasionalLainnya;

        $bebanPegawaiPemasaran = $this->hitungTotalAkun($jurnalDetails, '6.3.01');
        $bebanIklanPromosi = $this->hitungTotalAkun($jurnalDetails, '6.3.02');
        $bebanPemasaranLainnya = $this->hitungTotalAkun($jurnalDetails, '6.3.99');
        $totalBebanPemasaran = $bebanPegawaiPemasaran + $bebanIklanPromosi + $bebanPemasaranLainnya;

        $totalBeban = $totalBebanAdm + $totalBebanOperasional + $totalBebanPemasaran;
        $labaOperasi = $labaKotor - $totalBeban;

        $pendapatanBank = $this->hitungTotalAkun($jurnalDetails, '7.1.01');
        $pendapatanBantuan = $this->hitungTotalAkun($jurnalDetails, '7.1.02');
        $pendapatanDividen = $this->hitungTotalAkun($jurnalDetails, '7.1.03');
        $pendapatanDenda = $this->hitungTotalAkun($jurnalDetails, '7.1.04');
        $pendapatanIklan = $this->hitungTotalAkun($jurnalDetails, '7.1.05');
        $pendapatanLainnya = $this->hitungTotalAkun($jurnalDetails, '7.1.99');
        $totalPendapatanLain = $pendapatanBank + $pendapatanBantuan + $pendapatanDividen + 
                               $pendapatanDenda + $pendapatanIklan + $pendapatanLainnya;

        $bebanBank = $this->hitungTotalAkun($jurnalDetails, '7.2.01');
        $bebanBunga = $this->hitungTotalAkun($jurnalDetails, '7.2.02');
        $bebanDenda = $this->hitungTotalAkun($jurnalDetails, '7.2.03');
        $bebanLainnya = $this->hitungTotalAkun($jurnalDetails, '7.2.99');
        $totalBebanLain = $bebanBank + $bebanBunga + $bebanDenda + $bebanLainnya;

        $bebanPajak = $this->hitungTotalAkun($jurnalDetails, '7.3.01');
        $totalPendapatanBebanLain = $totalPendapatanLain - $totalBebanLain - $bebanPajak;

        $labaBersihSebelumBagiHasil = $labaOperasi + $totalPendapatanBebanLain;
        $bagiHasil = $this->hitungTotalAkun($jurnalDetails, '3.2.01');
        $labaBersihSetelahBagiHasil = $labaBersihSebelumBagiHasil - $bagiHasil;

        $pdf = PDF::loadView('laba_rugi.pdf', compact(
            'pendapatanWisata', 'pendapatanAirBersih', 'pendapatanSampah', 'pendapatanSewa',
            'pendapatanJasaPelayanan', 'pendapatanTransportasi', 'pendapatanParkir',
            'pendapatanSimpanPinjam', 'pendapatanPelatihan', 'pendapatanPenginapan',
            'pendapatanKomisi', 'totalPendapatanJasa', 'pendapatanBarangDagangan',
            'pendapatanBarangJadi', 'totalPendapatan', 'hppBarangDagangan', 'hppBarangJadi',
            'totalHPP', 'labaKotor', 'bebanPegawaiAdum', 'bebanPerlengkapan', 'bebanPemeliharaan',
            'bebanUtilitas', 'bebanSewaAsuransi', 'bebanKebersihanKeamanan', 'bebanPenyusutan',
            'bebanAdmLainnya', 'totalBebanAdm', 'bebanPegawaiOperasional', 'bebanPemeliharaanOperasional',
            'bebanKeamananOperasional', 'bebanOperasionalLainnya', 'totalBebanOperasional',
            'bebanPegawaiPemasaran', 'bebanIklanPromosi', 'bebanPemasaranLainnya', 'totalBebanPemasaran',
            'totalBeban', 'labaOperasi', 'pendapatanBank', 'pendapatanBantuan', 'pendapatanDividen',
            'pendapatanDenda', 'pendapatanIklan', 'pendapatanLainnya', 'totalPendapatanLain',
            'bebanBank', 'bebanBunga', 'bebanDenda', 'bebanLainnya', 'totalBebanLain', 'bebanPajak',
            'totalPendapatanBebanLain', 'labaBersihSebelumBagiHasil', 'bagiHasil', 'labaBersihSetelahBagiHasil',
            'tahun'
        ));

        return $pdf->download('laporan_laba_rugi_'.$tahun.'.pdf');
    }

    private function hitungTotalAkun($jurnalDetails, $kodeAkun)
    {
        $totalDebit = $jurnalDetails->filter(function ($detail) use ($kodeAkun) {
            return $detail->tipe === 'debit' && strpos($detail->akun, $kodeAkun) === 0;
        })->sum('jumlah');

        $totalKredit = $jurnalDetails->filter(function ($detail) use ($kodeAkun) {
            return $detail->tipe === 'kredit' && strpos($detail->akun, $kodeAkun) === 0;
        })->sum('jumlah');

        // Pendapatan (4.x.x) dan Pendapatan Lain-lain (7.1.x)
        if (strpos($kodeAkun, '4.') === 0 || strpos($kodeAkun, '7.1.') === 0) {
            return $totalKredit - $totalDebit;
        } 
        // Beban (5.x.x, 6.x.x, 7.2.x, 7.3.x)
        elseif (strpos($kodeAkun, '5.') === 0 || strpos($kodeAkun, '6.') === 0 || 
                strpos($kodeAkun, '7.2.') === 0 || strpos($kodeAkun, '7.3.') === 0) {
            return $totalDebit - $totalKredit;
        } 
        // Default untuk akun lain (jika ada)
        else {
            return $totalDebit - $totalKredit;
        }
    }
}