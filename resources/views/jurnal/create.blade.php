@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Jurnal</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jurnal.store') }}" method="POST" id="jurnalForm">
        @csrf

        <div class="mb-3">
            <label for="tanggal">Tanggal:</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
            <label for="no_bukti">No Bukti:</label>
            <input type="text" name="no_bukti" class="form-control" value="{{ old('no_bukti') }}" required maxlength="50">
        </div>

        <div class="mb-3">
            <label for="keterangan">Keterangan:</label>
            <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}">
        </div>

        <div class="mb-3">
            <label for="arus_kas">Arus Kas:</label>
            <select name="arus_kas" class="form-control" required>
                <option value="">-- Pilih Arus Kas --</option>
                @foreach([
                    '-',
                    'Arus Kas Masuk dari Aktivitas Operasi',
                    'Arus Kas Keluar dari Aktivitas Operasi',
                    'Arus Kas Masuk dari Aktivitas Investasi',
                    'Arus Kas Keluar dari Aktivitas Investasi',
                    'Arus Kas Masuk dari Aktivitas Pembiayaan',
                    'Arus Kas Keluar dari Aktivitas Pembiayaan'
                ] as $arus)
                    <option value="{{ $arus }}" {{ old('arus_kas') == $arus ? 'selected' : '' }}>{{ $arus }}</option>
                @endforeach
            </select>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Debit</h5>
                <button type="button" class="btn btn-sm btn-primary" id="addDebit">Tambah Akun Debit</button>
            </div>
            <div class="card-body" id="debitContainer">
                <div class="row debit-row mb-2">
                    <div class="col-md-6">
                        <select name="debit[0][akun]" class="form-control debit-akun" required>
                            <option value="">-- Pilih Akun Debit --</option>
                            @foreach($akunOptions as $akun)
                                <option value="{{ $akun }}">{{ $akun }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="debit[0][jumlah]" class="form-control debit-jumlah" placeholder="Jumlah" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm remove-row">Hapus</button>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <strong>Total Debit: <span id="totalDebit">0</span></strong>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Kredit</h5>
                <button type="button" class="btn btn-sm btn-primary" id="addKredit">Tambah Akun Kredit</button>
            </div>
            <div class="card-body" id="kreditContainer">
                <div class="row kredit-row mb-2">
                    <div class="col-md-6">
                        <select name="kredit[0][akun]" class="form-control kredit-akun" required>
                            <option value="">-- Pilih Akun Kredit --</option>
                            @foreach($akunOptions as $akun)
                                <option value="{{ $akun }}">{{ $akun }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="kredit[0][jumlah]" class="form-control kredit-jumlah" placeholder="Jumlah" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm remove-row">Hapus</button>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <strong>Total Kredit: <span id="totalKredit">0</span></strong>
            </div>
        </div>

        <div class="alert alert-info" id="balanceInfo">
            Debit dan Kredit seimbang.
        </div>

        <button type="submit" class="btn btn-primary" id="submitBtn">Simpan</button>
    </form>
</div>

@php
    $akunOptions = [
        '1.1.01.01 Kas Tunai',
'1.1.01.02 Kas di Bank BSI',
'1.1.01.03 Kas di Bank Mandiri',
'1.1.01.04 Kas di Bank BRI',
'1.1.01.98 Kas Kecil (Petty Cash)',
'1.1.02.01 Deposito <= 3 bulan',
'1.1.02.99 Setara Kas Lainnya',
'1.1.03.01 Piutang Usaha',
'1.1.03.02 Piutang kepada Pegawai',
'1.1.03.99 Piutang Lainnya',
'1.1.04.01 Penyisihan Piutang Usaha Tak Tertagih',
'1.1.04.02 Penyisihan Piutang kepada Pegawai Tak Tertagih',
'1.1.04.99 Penyisihan Piutang Lainnya Tak Tertagih',
'1.1.05.01 Persediaan Barang Dagangan',
'1.1.05.02 Persediaan Bahan Baku',
'1.1.05.03 Persediaan Barang Dalam Proses',
'1.1.05.04 Persediaan Barang Jadi',
'1.1.06.01 Alat Tulis Kantor (ATK)',
'1.1.07.01 Sewa Dibayar Dimuka',
'1.1.07.02 Asuransi Dibayar Dimuka',
'1.1.07.03 PPh 25',
'1.1.07.04 PPN Masukan',
'1.1.98.99 Aset Lancar Lainnya',
'1.1.99.01 RK Unit Wisata',
'1.1.99.02 RK Unit Restoran',
'1.1.99.03 RK Unit Minimart Desa',
'1.1.99.04 RK Unit Gedung Serbaguna',
'1.1.99.05 RK Unit Simpan Pinjam',
'1.1.99.06 RK Unit Pengelolaan Air Bersih',
'1.1.99.07 RK Unit Pengelolaan Sampah',
'1.2.01.01 Deposito > 3 bulan',
'1.2.01.99 Investasi Lainnya',
'1.3.01.01 Tanah',
'1.3.02.01 Kendaraan',
'1.3.03.01 Peralatan dan Mesin',
'1.3.04.01 Meubelair',
'1.3.05.01 Gedung dan Bangunan',
'1.3.06.01 Konstruksi Dalam Pengerjaan',
'1.3.07.01 Akumulasi Penyusutan Kendaraan',
'1.3.07.02 Akumulasi Penyusutan Peralatan dan Mesin',
'1.3.07.03 Akumulasi Penyusutan Meubelair',
'1.3.07.04 Akumulasi Penyusutan Gedung dan Bangunan',
'1.3.99.99 Aset Tetap Lainnya',
'1.4.01.01 Software',
'1.4.01.02 Patent',
'1.4.01.03 Trademark',
'1.4.02.01 Amortisasi Aset takberwujud',
'1.9.01.01 Aset Lain-lain',
'1.9.01.02 Akumulasi Penyusutan Aset Lain-lain',
'2.1.01.01 Utang Usaha',
'2.1.02.01 PPN Keluaran',
'2.1.02.02 PPh 21',
'2.1.02.03 PPh 23',
'2.1.02.04 PPh 29',
'2.1.03.01 Utang Gaji dan Tunjangan',
'2.1.03.02 Utang Gaji/Upah Karyawan',
'2.1.04.01 Utang Listrik',
'2.1.04.02 Utang Telepon/Internet',
'2.1.04.93 Utang Utilitas Lainnya',
'2.1.05.01 Utang kepada Pihak Ketiga Jk. Pendek',
'2.1.05.99 Utang kepada Pihak Ketiga Jk. Pendek Lainnya',
'2.1.09.99 Utang Jangka Pendek Lainnya',
'2.2.01.01 Utang Ke Bank',
'2.2.02.01 Utang kepada Pihak Ketiga Jk. Panjang',
'2.2.99.99 Utang Jangka Panjang Lainnya',
'3.1.01.01 Penyertaan Modal Desa',
'3.1.01.02 Penyertaan Modal Desa Awal',
'3.1.02.01 Penyertaan Modal Masyarakat',
'3.1.02.02 Penyertaan Modal Masyarakat Desa Awal',
'3.2.01.01 Bagi Hasil Penyertaan Modal Desa',
'3.2.01.02 Bagi Hasil Penyertaan Modal Desa A',
'3.2.01.03 Bagi Hasil Penyertaan Modal Desa B',
'3.2.01.04 Bagi Hasil Penyertaan Modal Desa C',
'3.2.02.01 Bagi Hasil Penyertaan Modal Masyarakat',
'3.2.02.02 Bagi Hasil Penyertaan Modal Masyarakat Desa A',
'3.2.02.03 Bagi Hasil Penyertaan Modal Masyarakat Desa B',
'3.2.02.04 Bagi Hasil Penyertaan Modal Masyarakat Desa C',
'3.3.01.01 Saldo Laba Tidak Dicadangkan',
'3.3.01.02 Saldo Laba Dicadangkan untuk Pembelian Aset Tetap',
'3.3.01.03 Saldo Laba Dicadangkan untuk Pembayaran Utang Jangka Panjang',
'3.3.09.01 RK Pusat',
'3.9.01.01 Ikhtisar Laba Rugi',
'4.1.01.01 Pendapatan Tiket',
'4.1.01.02 Pendapatan Wahana',
'4.1.01.03 Pendapatan Paket Wisata',
'4.1.02.01 Pendapatan Pengelolaan Air Bersih',
'4.1.03.01 Pendapatan Pengelolaan Sampah',
'4.1.04.01 Pendapatan Sewa Tempat Outbound',
'4.1.04.02 Pendapatan Sewa Tempat untuk Toko/Kios',
'4.1.04.03 Pendapatan Sewa Gedung',
'4.1.04.04 Pendapatan Sewa Mobil',
'4.1.04.05 Pendapatan Sewa Peralatan Gedung',
'4.1.04.99 Pendapatan Sewa Lainnya',
'4.1.05.01 Pendapatan Jasa Pembayaran Listrik',
'4.1.05.99 Pendapatan Jasa Pelayanan lainnya',
'4.1.06.01 Pendapatan Transportasi',
'4.1.07.01 Pendapatan Parkir Mobil',
'4.1.07.02 Pendapatan Parkir Motor',
'4.1.08.01 Pendapatan Simpan Pinjam',
'4.1.09.01 Pendapatan Pelatihan',
'4.1.10.01 Pendapatan Homestay',
'4.1.11.01 Pendapata Komisi',
'4.2.01.01 Pendapatan Penjualan Makanan/Minuman',
'4.2.01.02 Pendapatan Penjualan Pakaian/Kaos/Jaket',
'4.2.01.03 Pendapatan Penjualan Hasil Kerajinan/Suvenir',
'4.2.01.04 Pendapatan Penjualan Buku',
'4.2.01.05 Pendapatan Penjualan Biji Kopi',
'4.2.01.06 Pendapatan Penjualan Bensin',
'4.2.01.99 Diskon Penjualan Barang Dagangan',
'4.3.01.01 Pendapatan Katering',
'4.3.01.02 Pendapatan Restoran',
'4.3.01.03 Pendapatan Kopi',
'4.3.01.04 Diskon Penjualan Barang Jadi',
'5.1.01.01 Harga Pokok Penjualan Barang Dagangan',
'5.2.01.01 Harga Pokok Penjualan Barang Jadi',
'5.3.01.01 Harga Pokok Produksi',
'6.1.01.01 Beban Gaji dan Tunjangan Bag. Adum',
'6.1.01.02 Beban Honor Lembur Bag. Adum',
'6.1.01.03 Beban Honor Narasumber',
'6.1.01.04 Beban Insentif (Bonus) Bag. Adum',
'6.1.01.05 Beban Komisi Bag. Adum',
'6.1.01.06 Beban Seragam Pegawai Bag. Adum',
'6.1.01.07 Beban Penguatan SDM',
'6.1.01.99 Beban Pegawai Bag. Adum Lainnya',
'6.1.02.01 Beban Alat Tulis Kantor (ATK)',
'6.1.02.02 Beban Foto Copy',
'6.1.02.03 Beban Konsumsi Rapat',
'6.1.02.04 Beban Cetak dan Dekorasi',
'6.1.02.99 Beban Perlengkapan Lainnya',
'6.1.03.01 Beban Pemeliharaan dan Perbaikan',
'6.1.04.01 Beban Listrik',
'6.1.04.02 Beban Telepon/Internet',
'6.1.04.99 Beban Utilitas Lainnya',
'6.1.05.01 Beban Sewa',
'6.1.05.02 Beban Asuransi',
'6.1.06.01 Beban Kebersihan',
'6.1.06.02 Beban Keamanan',
'6.1.07.01 Beban Penyisihan Piutang Tak Tertagih',
'6.1.07.02 Beban Penyusutan Kendaraan',
'6.1.07.03 Beban Penyusutan Peralatan dan Mesin',
'6.1.07.04 Beban Penyusutan Meubelair',
'6.1.07.05 Beban Penyusutan Gedung dan Bangunan',
'6.1.07.06 Beban Amortisasi Aset takberwujud',
'6.1.99.01 Beban Parkir',
'6.1.99.02 Beban Audit',
'6.1.99.03 Beban Perjalanan Dinas',
'6.1.99.04 Beban Transportasi',
'6.1.99.05 Beban Jamuan Tamu',
'6.1.99.99 Beban Administrasi dan Umum Lainnya',
'6.2.01.01 Beban Gaji/Upah Bag. Operasional',
'6.2.01.02 Beban Uang Makan Bag. Operasional',
'6.2.02.01 Beban Pemeliharaan Wahana',
'6.2.02.02 Beban Perbaikan dan Renovasi',
'6.2.03.01 Beban Tim SAR',
'6.2.03.02 Beban P3K',
'6.2.99.01 Beban Komunikasi',
'6.2.99.02 Beban Sewa Lokasi',
'6.2.99.03 Beban Pakan Ikan',
'6.2.99.99 Beban Operasional Lainnya',
'6.3.01.01 Beban Gaji/Upah Bag. Pemasaran',
'6.3.01.02 Beban Insentif (Bonus) Bag. Pemasaran',
'6.3.01.03 Beban Seragam Pegawai Bag. Pemasaran',
'6.3.02.01 Beban Iklan',
'6.3.02.02 Beban Promosi wartawan',
'6.3.02.03 Beban Dana Sosial',
'6.3.99.99 Beban Pemasaran Lainnya',
'7.1.01.01 Pendapatan Bunga Bank',
'7.1.01.02 Pendapatan Fee Agen BNI 46',
'7.1.02.01 Pendapatan dari Desa',
'7.1.02.02 Pendapatan Bantuan/Sumbangan/Hibah',
'7.1.03.01 Pendapatan Dividen',
'7.1.04.01 Pendapatan Denda',
'7.1.05.01 Pendapatan Iklan',
'7.1.99.01 Keuntungan Penjualan Aset Tetap',
'7.1.99.99 Pendapatan Lain-lain lainnya',
'7.2.01.01 Beban Administrasi Bank',
'7.2.02.01 Beban Bunga',
'7.2.03.01 Beban Denda',
'7.2.99.01 Kerugian Penjualan Aset Tetap',
'7.2.99.99 Beban Lain-lain lainnya',
'7.3.01.01 Beban Pajak Air Permukaan',
'7.3.01.02 Beban Pajak Bunga Bank',
'7.3.01.03 Beban Pajak Daerah',
'7.3.01.04 Beban Pajak Hiburan',
'7.3.01.05 Beban Pajak Reklame',
'7.3.01.06 Beban PPh 21',
'7.3.01.07 Beban PPh 23',
'7.3.01.08 Beban PPh 25',
'7.3.01.09 Beban PPh 29',
'7.3.01.10 Beban PPh Final',
'7.3.01.99 Beban Pajak Lainnya'
    ];
@endphp

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Format angka
    function formatNumber(input) {
        let value = input.value.replace(/[^0-9]/g, '');
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        input.value = value;
        return value.replace(/\./g, '');
    }

    // Hitung total
    function calculateTotal() {
        let totalDebit = 0;
        document.querySelectorAll('.debit-jumlah').forEach(input => {
            totalDebit += parseInt(formatNumber(input)) || 0;
        });

        let totalKredit = 0;
        document.querySelectorAll('.kredit-jumlah').forEach(input => {
            totalKredit += parseInt(formatNumber(input)) || 0;
        });

        document.getElementById('totalDebit').textContent = totalDebit.toLocaleString('id-ID');
        document.getElementById('totalKredit').textContent = totalKredit.toLocaleString('id-ID');

        const balanceInfo = document.getElementById('balanceInfo');
        const submitBtn = document.getElementById('submitBtn');
        
        if (totalDebit === totalKredit) {
            balanceInfo.className = 'alert alert-info';
            balanceInfo.textContent = 'Debit dan Kredit seimbang.';
            submitBtn.disabled = false;
        } else {
            balanceInfo.className = 'alert alert-danger';
            balanceInfo.textContent = 'Debit dan Kredit tidak seimbang! Selisih: ' + 
                Math.abs(totalDebit - totalKredit).toLocaleString('id-ID');
            submitBtn.disabled = true;
        }
    }

    // Format input jumlah
    document.querySelectorAll('.debit-jumlah, .kredit-jumlah').forEach(input => {
        input.addEventListener('input', function() {
            formatNumber(this);
            calculateTotal();
        });
    });

    // Tambah baris debit
    let debitIndex = 1;
    document.getElementById('addDebit').addEventListener('click', function() {
        const newRow = document.createElement('div');
        newRow.className = 'row debit-row mb-2';
        newRow.innerHTML = `
            <div class="col-md-6">
                <select name="debit[${debitIndex}][akun]" class="form-control debit-akun" required>
                    <option value="">-- Pilih Akun Debit --</option>
                    @foreach($akunOptions as $akun)
                        <option value="{{ $akun }}">{{ $akun }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="debit[${debitIndex}][jumlah]" class="form-control debit-jumlah" placeholder="Jumlah" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm remove-row">Hapus</button>
            </div>
        `;
        document.getElementById('debitContainer').appendChild(newRow);
        debitIndex++;
        
        // Tambah event listener untuk input jumlah baru
        newRow.querySelector('.debit-jumlah').addEventListener('input', function() {
            formatNumber(this);
            calculateTotal();
        });
    });

    // Tambah baris kredit
    let kreditIndex = 1;
    document.getElementById('addKredit').addEventListener('click', function() {
        const newRow = document.createElement('div');
        newRow.className = 'row kredit-row mb-2';
        newRow.innerHTML = `
            <div class="col-md-6">
                <select name="kredit[${kreditIndex}][akun]" class="form-control kredit-akun" required>
                    <option value="">-- Pilih Akun Kredit --</option>
                    @foreach($akunOptions as $akun)
                        <option value="{{ $akun }}">{{ $akun }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="kredit[${kreditIndex}][jumlah]" class="form-control kredit-jumlah" placeholder="Jumlah" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm remove-row">Hapus</button>
            </div>
        `;
        document.getElementById('kreditContainer').appendChild(newRow);
        kreditIndex++;
        
        // Tambah event listener untuk input jumlah baru
        newRow.querySelector('.kredit-jumlah').addEventListener('input', function() {
            formatNumber(this);
            calculateTotal();
        });
    });

    // Hapus baris
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            const row = e.target.closest('.row');
            row.remove();
            calculateTotal();
        }
    });

    // Format semua input jumlah saat form di-submit
    document.getElementById('jurnalForm').addEventListener('submit', function() {
        document.querySelectorAll('.debit-jumlah, .kredit-jumlah').forEach(input => {
            input.value = input.value.replace(/\./g, '');
        });
    });
});
</script>
@endsection