<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurnal;
use App\Models\JurnalDetail;
use App\Models\SaldoAwalKas;
use PDF;

class ArusKasController extends Controller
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

        // Hitung arus kas
        $arusKasMasukOperasi = 0;
        $arusKasKeluarOperasi = 0;
        $arusKasMasukInvestasi = 0;
        $arusKasKeluarInvestasi = 0;
        $arusKasMasukPembiayaan = 0;
        $arusKasKeluarPembiayaan = 0;

        foreach ($jurnalDetails as $detail) {
            $jurnal = $detail->jurnal;
            
            if (strpos($detail->akun, '1.1.01') === 0) {
                if ($jurnal->arus_kas == 'Arus Kas Masuk dari Aktivitas Operasi') {
                    if ($detail->tipe === 'debit') {
                        $arusKasMasukOperasi += $detail->jumlah;
                    } else {
                        $arusKasKeluarOperasi += $detail->jumlah;
                    }
                } elseif ($jurnal->arus_kas == 'Arus Kas Keluar dari Aktivitas Operasi') {
                    if ($detail->tipe === 'kredit') {
                        $arusKasKeluarOperasi += $detail->jumlah;
                    } else {
                        $arusKasMasukOperasi += $detail->jumlah;
                    }
                } elseif ($jurnal->arus_kas == 'Arus Kas Masuk dari Aktivitas Investasi') {
                    if ($detail->tipe === 'debit') {
                        $arusKasMasukInvestasi += $detail->jumlah;
                    } else {
                        $arusKasKeluarInvestasi += $detail->jumlah;
                    }
                } elseif ($jurnal->arus_kas == 'Arus Kas Keluar dari Aktivitas Investasi') {
                    if ($detail->tipe === 'kredit') {
                        $arusKasKeluarInvestasi += $detail->jumlah;
                    } else {
                        $arusKasMasukInvestasi += $detail->jumlah;
                    }
                } elseif ($jurnal->arus_kas == 'Arus Kas Masuk dari Aktivitas Pembiayaan') {
                    if ($detail->tipe === 'debit') {
                        $arusKasMasukPembiayaan += $detail->jumlah;
                    } else {
                        $arusKasKeluarPembiayaan += $detail->jumlah;
                    }
                } elseif ($jurnal->arus_kas == 'Arus Kas Keluar dari Aktivitas Pembiayaan') {
                    if ($detail->tipe === 'kredit') {
                        $arusKasKeluarPembiayaan += $detail->jumlah;
                    } else {
                        $arusKasMasukPembiayaan += $detail->jumlah;
                    }
                }
            }
        }

        // Hitung arus kas bersih
        $arusKasBersihOperasi = $arusKasMasukOperasi - $arusKasKeluarOperasi;
        $arusKasBersihInvestasi = $arusKasMasukInvestasi - $arusKasKeluarInvestasi;
        $arusKasBersihPembiayaan = $arusKasMasukPembiayaan - $arusKasKeluarPembiayaan;

        // Hitung kenaikan (penurunan) kas
        $kenaikanPenurunanKas = $arusKasBersihOperasi + $arusKasBersihInvestasi + $arusKasBersihPembiayaan;

        // Hitung saldo kas awal dan akhir secara dinamis
        $saldoKasAwal = $this->hitungSaldoKasAwal($tahun, $bulan);
        $saldoKasAkhir = $saldoKasAwal + $kenaikanPenurunanKas;

        return view('arus_kas.index', compact(
            'arusKasMasukOperasi',
            'arusKasKeluarOperasi',
            'arusKasBersihOperasi',
            'arusKasMasukInvestasi',
            'arusKasKeluarInvestasi',
            'arusKasBersihInvestasi',
            'arusKasMasukPembiayaan',
            'arusKasKeluarPembiayaan',
            'arusKasBersihPembiayaan',
            'kenaikanPenurunanKas',
            'saldoKasAwal',
            'saldoKasAkhir',
            'tahun',
            'bulan'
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

        // Hitung arus kas (sama seperti method index)
        $arusKasMasukOperasi = 0;
        $arusKasKeluarOperasi = 0;
        $arusKasMasukInvestasi = 0;
        $arusKasKeluarInvestasi = 0;
        $arusKasMasukPembiayaan = 0;
        $arusKasKeluarPembiayaan = 0;

        foreach ($jurnalDetails as $detail) {
            $jurnal = $detail->jurnal;
            
            if (strpos($detail->akun, '1.1.01') === 0) {
                if ($jurnal->arus_kas == 'Arus Kas Masuk dari Aktivitas Operasi') {
                    if ($detail->tipe === 'debit') {
                        $arusKasMasukOperasi += $detail->jumlah;
                    } else {
                        $arusKasKeluarOperasi += $detail->jumlah;
                    }
                } elseif ($jurnal->arus_kas == 'Arus Kas Keluar dari Aktivitas Operasi') {
                    if ($detail->tipe === 'kredit') {
                        $arusKasKeluarOperasi += $detail->jumlah;
                    } else {
                        $arusKasMasukOperasi += $detail->jumlah;
                    }
                } elseif ($jurnal->arus_kas == 'Arus Kas Masuk dari Aktivitas Investasi') {
                    if ($detail->tipe === 'debit') {
                        $arusKasMasukInvestasi += $detail->jumlah;
                    } else {
                        $arusKasKeluarInvestasi += $detail->jumlah;
                    }
                } elseif ($jurnal->arus_kas == 'Arus Kas Keluar dari Aktivitas Investasi') {
                    if ($detail->tipe === 'kredit') {
                        $arusKasKeluarInvestasi += $detail->jumlah;
                    } else {
                        $arusKasMasukInvestasi += $detail->jumlah;
                    }
                } elseif ($jurnal->arus_kas == 'Arus Kas Masuk dari Aktivitas Pembiayaan') {
                    if ($detail->tipe === 'debit') {
                        $arusKasMasukPembiayaan += $detail->jumlah;
                    } else {
                        $arusKasKeluarPembiayaan += $detail->jumlah;
                    }
                } elseif ($jurnal->arus_kas == 'Arus Kas Keluar dari Aktivitas Pembiayaan') {
                    if ($detail->tipe === 'kredit') {
                        $arusKasKeluarPembiayaan += $detail->jumlah;
                    } else {
                        $arusKasMasukPembiayaan += $detail->jumlah;
                    }
                }
            }
        }

        $arusKasBersihOperasi = $arusKasMasukOperasi - $arusKasKeluarOperasi;
        $arusKasBersihInvestasi = $arusKasMasukInvestasi - $arusKasKeluarInvestasi;
        $arusKasBersihPembiayaan = $arusKasMasukPembiayaan - $arusKasKeluarPembiayaan;
        $kenaikanPenurunanKas = $arusKasBersihOperasi + $arusKasBersihInvestasi + $arusKasBersihPembiayaan;
        $saldoKasAwal = $this->hitungSaldoKasAwal($tahun, $bulan);
        $saldoKasAkhir = $saldoKasAwal + $kenaikanPenurunanKas;

        $pdf = PDF::loadView('arus_kas.pdf', compact(
            'arusKasMasukOperasi',
            'arusKasKeluarOperasi',
            'arusKasBersihOperasi',
            'arusKasMasukInvestasi',
            'arusKasKeluarInvestasi',
            'arusKasBersihInvestasi',
            'arusKasMasukPembiayaan',
            'arusKasKeluarPembiayaan',
            'arusKasBersihPembiayaan',
            'kenaikanPenurunanKas',
            'saldoKasAwal',
            'saldoKasAkhir',
            'tahun'
        ));

        return $pdf->download('laporan_arus_kas_'.$tahun.'.pdf');
    }

    private function hitungSaldoKasAwal($tahun, $bulan = null)
    {
        // Ambil saldo awal dari database berdasarkan tahun
        $saldoAwalTahun = SaldoAwalKas::where('tahun', $tahun)->first();
        $saldoAwal = $saldoAwalTahun ? $saldoAwalTahun->jumlah : 0;

        // Jika tidak ada filter bulan, kembalikan saldo awal tahun
        if (!$bulan) {
            return $saldoAwal;
        }

        // Hitung saldo kas sampai akhir bulan sebelumnya
        $query = JurnalDetail::with('jurnal')
            ->join('jurnals', 'jurnal_details.jurnal_id', '=', 'jurnals.id')
            ->where('jurnal_details.akun', 'like', '1.1.01%')
            ->whereYear('jurnals.tanggal', $tahun)
            ->whereMonth('jurnals.tanggal', '<', $bulan);

        $jurnalDetails = $query->get();

        $totalDebit = $jurnalDetails->where('tipe', 'debit')->sum('jumlah');
        $totalKredit = $jurnalDetails->where('tipe', 'kredit')->sum('jumlah');

        return $saldoAwal + ($totalDebit - $totalKredit);
    }
}