@extends('layouts.pdf')

@section('content')
<div class="container">
    <h2 class="text-center">LAPORAN ARUS KAS</h2>
    
    <!-- Judul dinamis berdasarkan filter -->
    
        <h4 class="text-center">Untuk Tahun yang Berakhir Sampai dengan 31 Desember {{ $tahun }}</h4>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="65%">Uraian</th>
                    <th width="30%">Tahun {{ $tahun }}</th>
                </tr>
            </thead>
            <tbody>
                <!-- ARUS KAS DARI AKTIVITAS OPERASI -->
                <tr class="table-secondary">
                    <td>1</td>
                    <td><strong>ARUS KAS DARI AKTIVITAS OPERASI</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Arus Kas Masuk</td>
                    <td></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Penerimaan Kas dari Pendapatan</td>
                    <td>Rp {{ number_format($arusKasMasukOperasi, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>4</td>
                    <td><strong>Jumlah Arus Kas Masuk dari Aktivitas Operasi</strong></td>
                    <td><strong>Rp {{ number_format($arusKasMasukOperasi, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Arus Kas Keluar</td>
                    <td></td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Pengeluaran Kas untuk Pembayaran Beban-Beban</td>
                    <td>Rp {{ number_format($arusKasKeluarOperasi, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>7</td>
                    <td><strong>Jumlah Arus Kas Keluar dari Aktivitas Operasi</strong></td>
                    <td><strong>Rp {{ number_format($arusKasKeluarOperasi, 0, ',', '.') }}</strong></td>
                </tr>
                <tr class="table-dark text-white">
                    <td>8</td>
                    <td><strong>Arus Kas Bersih dari Aktivitas Operasi</strong></td>
                    <td><strong>Rp {{ number_format($arusKasBersihOperasi, 0, ',', '.') }}</strong></td>
                </tr>
                <!-- ARUS KAS DARI AKTIVITAS INVESTASI -->
                <tr class="table-secondary">
                    <td>9</td>
                    <td><strong>ARUS KAS DARI AKTIVITAS INVESTASI</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>Arus Kas Masuk</td>
                    <td></td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>Penerimaan Kas dari Penjualan Investasi/Aset Tetap</td>
                    <td>Rp {{ number_format($arusKasMasukInvestasi, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>12</td>
                    <td><strong>Jumlah Arus Kas Masuk dari Aktivitas Investasi</strong></td>
                    <td><strong>Rp {{ number_format($arusKasMasukInvestasi, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <td>13</td>
                    <td>Arus Kas Keluar</td>
                    <td></td>
                </tr>
                <tr>
                    <td>14</td>
                    <td>Pengeluaran Kas untuk Pembelian Investasi/Aset Tetap</td>
                    <td>Rp {{ number_format($arusKasKeluarInvestasi, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>15</td>
                    <td><strong>Jumlah Arus Kas Keluar dari Aktivitas Investasi</strong></td>
                    <td><strong>Rp {{ number_format($arusKasKeluarInvestasi, 0, ',', '.') }}</strong></td>
                </tr>
                <tr class="table-dark text-white">
                    <td>16</td>
                    <td><strong>Arus Kas Bersih dari Aktivitas Investasi</strong></td>
                    <td><strong>Rp {{ number_format($arusKasBersihInvestasi, 0, ',', '.') }}</strong></td>
                </tr>
                <!-- ARUS KAS DARI AKTIVITAS PEMBIAYAAN -->
                <tr class="table-secondary">
                    <td>17</td>
                    <td><strong>ARUS KAS DARI AKTIVITAS PEMBIAYAAN</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>18</td>
                    <td>Arus Kas Masuk</td>
                    <td></td>
                </tr>
                <tr>
                    <td>19</td>
                    <td>Penerimaan Utang Jangka Panjang dan Tambahan Penyertaan Modal</td>
                    <td>Rp {{ number_format($arusKasMasukPembiayaan, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>20</td>
                    <td><strong>Jumlah Arus Kas Masuk dari Aktivitas Pembiayaan</strong></td>
                    <td><strong>Rp {{ number_format($arusKasMasukPembiayaan, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <td>21</td>
                    <td>Arus Kas Keluar</td>
                    <td></td>
                </tr>
                <tr>
                    <td>22</td>
                    <td>Pembayaran Utang Jangka Panjang dan Bagi Hasil Penyertaan Modal</td>
                    <td>Rp {{ number_format($arusKasKeluarPembiayaan, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>23</td>
                    <td><strong>Jumlah Arus Kas Keluar dari Aktivitas Pembiayaan</strong></td>
                    <td><strong>Rp {{ number_format($arusKasKeluarPembiayaan, 0, ',', '.') }}</strong></td>
                </tr>
                <tr class="table-dark text-white">
                    <td>24</td>
                    <td><strong>Arus Kas Bersih dari Aktivitas Pembiayaan</strong></td>
                    <td><strong>Rp {{ number_format($arusKasBersihPembiayaan, 0, ',', '.') }}</strong></td>
                </tr>
                <!-- Kenaikan (Penurunan) Kas -->
                <tr class="table-dark text-white">
                    <td>25</td>
                    <td><strong>Kenaikan (Penurunan) Kas</strong></td>
                    <td><strong>Rp {{ number_format($kenaikanPenurunanKas, 0, ',', '.') }}</strong></td>
                </tr>
                <!-- Saldo Kas Awal dan Akhir -->
                <tr>
                    <td>26</td>
                    <td>Saldo Kas Awal Tahun</td>
                    <td>Rp {{ number_format($saldoKasAwal, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-dark text-white">
                    <td>27</td>
                    <td><strong>Saldo Kas Akhir Tahun</strong></td>
                    <td><strong>Rp {{ number_format($saldoKasAkhir, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <p class="text-end mt-3">Kabupaten Bandung, 31 Desember {{ $tahun }}</p>
    <p class="text-end"><strong>Direktur</strong></p>
    <p class="text-end mt-5"><strong>Suparman</strong></p>
</div>
@endsection