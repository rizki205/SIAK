@extends('layouts.pdf')

@section('content')
<div class="container">
    <h2 class="text-center">LAPORAN PERUBAHAN EKUITAS</h2>
    
    <!-- Tahun yang dipilih (tanpa form) -->
    <div class="mb-3 text-center">
        <p><strong>Tahun:</strong> {{ $tahun }}</p>
    </div>

    <!-- Judul dengan tahun yang dipilih -->
    <h4 class="text-center">Untuk Periode yang Berakhir Sampai dengan 31 Desember {{ $tahun }}</h4>
    <p class="text-center">(dalam rupiah)</p>

    <!-- Tabel Perubahan Modal -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Uraian</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <!-- Penyertaan Modal -->
            <tr class="table-secondary">
                <td>1</td>
                <td><strong>PENYERTAAN MODAL</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Penyertaan Modal Desa Awal</td>
                <td>Rp {{ number_format($penyertaanModalDesaAwal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Penyertaan Modal Masyarakat Awal</td>
                <td>Rp {{ number_format($penyertaanModalMasyarakatAwal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>4</td>
                <td><strong>Penambahan Investasi periode berjalan:</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>5</td>
                <td>Penyertaan Modal Desa</td>
                <td>Rp {{ number_format($penyertaanModalDesa, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>6</td>
                <td>Penyertaan Modal Masyarakat</td>
                <td>Rp {{ number_format($penyertaanModalMasyarakat, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td>7</td>
                <td><strong>Penyertaan Modal Akhir</strong></td>
                <td><strong>Rp {{ number_format($penyertaanModalAkhir, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Saldo Laba -->
            <tr class="table-secondary">
                <td>8</td>
                <td><strong>SALDO LABA</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>9</td>
                <td><strong>Saldo Laba Awal:</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>10</td>
                <td>Saldo Laba Tidak Dicadangkan</td>
                <td>Rp {{ number_format($saldoLabaTidakDicadangkan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>11</td>
                <td>Saldo Laba Dicadangkan</td>
                <td>Rp {{ number_format($saldoLabaDicadangkan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>12</td>
                <td>Laba (Rugi) periode berjalan</td>
                <td>Rp {{ number_format($labaRugiPeriodeBerjalan, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-secondary">
                <td>13</td>
                <td><strong>Bagi Hasil Penyertaan:</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>14</td>
                <td>Bagi Hasil Penyertaan Modal Desa</td>
                <td>Rp {{ number_format($bagiHasilModalDesa, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>15</td>
                <td>Bagi Hasil Penyertaan Modal Masyarakat</td>
                <td>Rp {{ number_format($bagiHasilModalMasyarakat, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td>16</td>
                <td><strong>Saldo Laba Akhir</strong></td>
                <td><strong>Rp {{ number_format($saldoLabaAkhir, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Ekuitas Akhir -->
            <tr class="table-dark text-white">
                <td>17</td>
                <td><strong>EKUITAS AKHIR</strong></td>
                <td><strong>Rp {{ number_format($ekuitasAkhir, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- Bagian Nama Desa, Tanggal, dan Tanda Tangan -->
    <div class="text-end mt-5">
        <p>Desa Panca Mukti, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p class="mt-5"><strong>Direktur</strong></p>
        <p class="mt-4"><strong>Suparman</strong></p>
    </div>
</div>
@endsection