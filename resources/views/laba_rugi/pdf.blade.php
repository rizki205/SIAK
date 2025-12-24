@extends('layouts.pdf')

@section('content')
<div class="container">
    <!-- Header Section -->
    <div class="header text-center mb-4">
        <h2>LAPORAN LABA RUGI</h2>
        
        @isset($bulan)
            <!-- Monthly Report -->
            <h4>Laporan Bulan {{ DateTime::createFromFormat('!m', $bulan)->format('F') }} Tahun {{ $tahun }}</h4>
            <div class="alert alert-info py-1" style="display: inline-block;">
                <i class="fas fa-info-circle"></i> Menampilkan hasil laba rugi khusus bulan {{ DateTime::createFromFormat('!m', $bulan)->format('F') }}
            </div>
        @else
            <!-- Annual Report -->
            <h4>Laporan Tahunan {{ $tahun }}</h4>
            <div class="alert alert-info py-1" style="display: inline-block;">
                <i class="fas fa-info-circle"></i> Menampilkan hasil laba rugi periode 1 Januari - 31 Desember {{ $tahun }}
            </div>
        @endisset
        
        <p class="text-muted mt-2">(dalam rupiah)</p>
    </div>

    <!-- Print Information -->
    <div class="d-flex justify-content-between mb-3" style="font-size: 12px;">
        <div>
            <strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
        </div>
        <div>
            <strong>Filter:</strong> 
            Tahun {{ $tahun }}
            @isset($bulan)
            | Bulan {{ DateTime::createFromFormat('!m', $bulan)->format('F') }}
            @endisset
        </div>
    </div>
    <!-- Tabel Laba Rugi -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="60%">Uraian</th>
                <th width="30%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <!-- Pendapatan Usaha -->
            <tr class="table-secondary">
                <td>1</td>
                <td colspan="2"><strong>PENDAPATAN USAHA</strong></td>
            </tr>
            
            <!-- Pendapatan Jasa -->
            <tr>
                <td>2</td>
                <td><strong>Pendapatan Jasa</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>3</td>
                <td class="ps-4">Pendapatan Wisata</td>
                <td>Rp {{ number_format($pendapatanWisata, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>4</td>
                <td class="ps-4">Pendapatan Pengelolaan Air Bersih</td>
                <td>Rp {{ number_format($pendapatanAirBersih, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>5</td>
                <td class="ps-4">Pendapatan Pengelolaan Sampah</td>
                <td>Rp {{ number_format($pendapatanSampah, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>6</td>
                <td class="ps-4">Pendapatan Sewa</td>
                <td>Rp {{ number_format($pendapatanSewa, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>7</td>
                <td class="ps-4">Pendapatan Jasa Pelayanan</td>
                <td>Rp {{ number_format($pendapatanJasaPelayanan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>8</td>
                <td class="ps-4">Pendapatan Transportasi</td>
                <td>Rp {{ number_format($pendapatanTransportasi, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>9</td>
                <td class="ps-4">Pendapatan Parkir</td>
                <td>Rp {{ number_format($pendapatanParkir, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>10</td>
                <td class="ps-4">Pendapatan Simpan Pinjam</td>
                <td>Rp {{ number_format($pendapatanSimpanPinjam, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>11</td>
                <td class="ps-4">Pendapatan Pelatihan</td>
                <td>Rp {{ number_format($pendapatanPelatihan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>12</td>
                <td class="ps-4">Pendapatan Penginapan/Homestay</td>
                <td>Rp {{ number_format($pendapatanPenginapan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>13</td>
                <td class="ps-4">Pendapatan Komisi</td>
                <td>Rp {{ number_format($pendapatanKomisi, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td>14</td>
                <td><strong>Total Pendapatan Jasa</strong></td>
                <td><strong>Rp {{ number_format($totalPendapatanJasa, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Pendapatan Penjualan -->
            <tr>
                <td>15</td>
                <td class="ps-4">Pendapatan Penjualan Barang Dagangan</td>
                <td>Rp {{ number_format($pendapatanBarangDagangan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>16</td>
                <td class="ps-4">Pendapatan Penjualan Barang Jadi</td>
                <td>Rp {{ number_format($pendapatanBarangJadi, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td>17</td>
                <td><strong>Total Pendapatan</strong></td>
                <td><strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Harga Pokok Penjualan -->
            <tr class="table-secondary">
                <td>18</td>
                <td colspan="2"><strong>HARGA POKOK PENJUALAN</strong></td>
            </tr>
            <tr>
                <td>19</td>
                <td class="ps-4">Harga Pokok Penjualan Barang Dagangan</td>
                <td>Rp {{ number_format($hppBarangDagangan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>20</td>
                <td class="ps-4">Harga Pokok Penjualan Barang Jadi</td>
                <td>Rp {{ number_format($hppBarangJadi, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td>21</td>
                <td><strong>Total Harga Pokok Penjualan</strong></td>
                <td><strong>Rp {{ number_format($totalHPP, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Laba Kotor -->
            <tr class="table-dark text-white">
                <td>22</td>
                <td><strong>Laba (Rugi) Kotor</strong></td>
                <td><strong>Rp {{ number_format($labaKotor, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Beban-Beban Usaha -->
            <tr class="table-secondary">
                <td>23</td>
                <td colspan="2"><strong>BEBAN-BEBAN USAHA</strong></td>
            </tr>
            
            <!-- Beban Administrasi dan Umum -->
            <tr>
                <td>24</td>
                <td><strong>Beban Administrasi dan Umum</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>25</td>
                <td class="ps-4">Beban Pegawai Bagian Administrasi Umum</td>
                <td>Rp {{ number_format($bebanPegawaiAdum, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>26</td>
                <td class="ps-4">Beban Perlengkapan</td>
                <td>Rp {{ number_format($bebanPerlengkapan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>27</td>
                <td class="ps-4">Beban Pemeliharaan dan Perbaikan</td>
                <td>Rp {{ number_format($bebanPemeliharaan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>28</td>
                <td class="ps-4">Beban Utilitas</td>
                <td>Rp {{ number_format($bebanUtilitas, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>29</td>
                <td class="ps-4">Beban Sewa dan Asuransi</td>
                <td>Rp {{ number_format($bebanSewaAsuransi, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>30</td>
                <td class="ps-4">Beban Kebersihan dan Keamanan</td>
                <td>Rp {{ number_format($bebanKebersihanKeamanan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>31</td>
                <td class="ps-4">Beban Penyisihan dan Penyusutan/Amortisasi</td>
                <td>Rp {{ number_format($bebanPenyusutan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>32</td>
                <td class="ps-4">Beban Administrasi dan Umum Lainnya</td>
                <td>Rp {{ number_format($bebanAdmLainnya, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td>33</td>
                <td><strong>Total Beban Administrasi Umum</strong></td>
                <td><strong>Rp {{ number_format($totalBebanAdm, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Beban Operasional -->
            <tr>
                <td>34</td>
                <td><strong>Beban Operasional</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>35</td>
                <td class="ps-4">Beban Pegawai Bagian Operasional</td>
                <td>Rp {{ number_format($bebanPegawaiOperasional, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>36</td>
                <td class="ps-4">Beban Pemeliharaan dan Perbaikan</td>
                <td>Rp {{ number_format($bebanPemeliharaanOperasional, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>37</td>
                <td class="ps-4">Beban Keamanan</td>
                <td>Rp {{ number_format($bebanKeamananOperasional, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>38</td>
                <td class="ps-4">Beban Operasional Lainnya</td>
                <td>Rp {{ number_format($bebanOperasionalLainnya, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td>39</td>
                <td><strong>Total Beban Operasional</strong></td>
                <td><strong>Rp {{ number_format($totalBebanOperasional, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Beban Pemasaran -->
            <tr>
                <td>40</td>
                <td><strong>Beban Pemasaran</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>41</td>
                <td class="ps-4">Beban Pegawai Bagian Pemasaran</td>
                <td>Rp {{ number_format($bebanPegawaiPemasaran, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>42</td>
                <td class="ps-4">Beban Iklan dan Promosi</td>
                <td>Rp {{ number_format($bebanIklanPromosi, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>43</td>
                <td class="ps-4">Beban Pemasaran Lainnya</td>
                <td>Rp {{ number_format($bebanPemasaranLainnya, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td>44</td>
                <td><strong>Total Beban Pemasaran</strong></td>
                <td><strong>Rp {{ number_format($totalBebanPemasaran, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Total Beban -->
            <tr class="table-dark text-white">
                <td>45</td>
                <td><strong>Total Beban-Beban</strong></td>
                <td><strong>Rp {{ number_format($totalBeban, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Laba Operasi -->
            <tr class="table-dark text-white">
                <td>46</td>
                <td><strong>Laba (Rugi) Operasi</strong></td>
                <td><strong>Rp {{ number_format($labaOperasi, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Pendapatan dan Beban Lain-lain -->
            <tr class="table-secondary">
                <td>47</td>
                <td colspan="2"><strong>PENDAPATAN DAN BEBAN LAIN-LAIN</strong></td>
            </tr>
            
            <!-- Pendapatan Lain-lain -->
            <tr>
                <td>48</td>
                <td><strong>Pendapatan Lain-lain</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>49</td>
                <td class="ps-4">Pendapatan dari Bank</td>
                <td>Rp {{ number_format($pendapatanBank, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>50</td>
                <td class="ps-4">Pendapatan Bantuan/Sumbangan/Hibah</td>
                <td>Rp {{ number_format($pendapatanBantuan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>51</td>
                <td class="ps-4">Pendapatan Dividen</td>
                <td>Rp {{ number_format($pendapatanDividen, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>52</td>
                <td class="ps-4">Pendapatan Denda</td>
                <td>Rp {{ number_format($pendapatanDenda, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>53</td>
                <td class="ps-4">Pendapatan Iklan</td>
                <td>Rp {{ number_format($pendapatanIklan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>54</td>
                <td class="ps-4">Pendapatan Lain-lain lainnya</td>
                <td>Rp {{ number_format($pendapatanLainnya, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td>55</td>
                <td><strong>Total Pendapatan Lain-lain</strong></td>
                <td><strong>Rp {{ number_format($totalPendapatanLain, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Beban Lain-lain -->
            <tr>
                <td>56</td>
                <td><strong>Beban Lain-lain</strong></td>
                <td></td>
            </tr>
            <tr>
                <td>57</td>
                <td class="ps-4">Beban Bank</td>
                <td>Rp {{ number_format($bebanBank, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>58</td>
                <td class="ps-4">Beban Bunga</td>
                <td>Rp {{ number_format($bebanBunga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>59</td>
                <td class="ps-4">Beban Denda</td>
                <td>Rp {{ number_format($bebanDenda, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>60</td>
                <td class="ps-4">Beban Lain-lain Lainnya</td>
                <td>Rp {{ number_format($bebanLainnya, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td>61</td>
                <td><strong>Total Beban Lain-lain</strong></td>
                <td><strong>Rp {{ number_format($totalBebanLain, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Beban Pajak -->
            <tr>
                <td>62</td>
                <td class="ps-4">Beban Pajak</td>
                <td>Rp {{ number_format($bebanPajak, 0, ',', '.') }}</td>
            </tr>
            
            <!-- Total Pendapatan dan Beban Lain-lain -->
            <tr class="table-light">
                <td>63</td>
                <td><strong>Total Pendapatan dan Beban Lain-lain</strong></td>
                <td><strong>Rp {{ number_format($totalPendapatanBebanLain, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Laba Bersih Sebelum Bagi Hasil -->
            <tr class="table-dark text-white">
                <td>64</td>
                <td><strong>Laba (Rugi) Bersih Sebelum Bagi Hasil</strong></td>
                <td><strong>Rp {{ number_format($labaBersihSebelumBagiHasil, 0, ',', '.') }}</strong></td>
            </tr>
            
            <!-- Bagi Hasil ke Pemilik -->
            <tr>
                <td>65</td>
                <td class="ps-4">Bagi Hasil ke Pemilik</td>
                <td>Rp {{ number_format($bagiHasil, 0, ',', '.') }}</td>
            </tr>
            
            <!-- Laba Bersih Setelah Bagi Hasil -->
            <tr class="table-dark text-white">
                <td>66</td>
                <td><strong>Laba (Rugi) Bersih Setelah Bagi Hasil ke Pemilik</strong></td>
                <td><strong>Rp {{ number_format($labaBersihSetelahBagiHasil, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- Bagian Tanda Tangan -->
    <div class="text-end mt-5">
        <p>Desa Panca Mukti, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <div style="margin-top: 100px;">
            <p><strong>Direktur</strong></p>
            <p><strong>Suparman</strong></p>
        </div>
    </div>
</div>
@endsection