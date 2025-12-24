@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center">LAPORAN POSISI KEUANGAN (NERACA)</h2>
    <!-- Judul dengan tahun yang dipilih -->
    <h4 class="text-center">Per 31 Desember {{ $tahun }}</h4>
    <!-- Form Filter Tahun -->
    <form action="{{ route('neraca.index') }}" method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <label for="tahun" class="form-label">Pilih Tahun:</label>
                <select name="tahun" id="tahun" class="form-select">
                    @for ($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4 align-self-end">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('neraca.export.pdf', ['tahun' => $tahun]) }}" 
                   class="btn btn-danger ml-2">
                    Export PDF
                </a>
            </div>
        </div>
    </form>

    

    <!-- Tabel Neraca -->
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
                <!-- ASET -->
                <tr class="table-secondary">
                    <td>1</td>
                    <td colspan="2"><strong>ASET</strong></td>
                </tr>
                
                <!-- Aset Lancar -->
                <tr>
                    <td>2</td>
                    <td><strong>Aset Lancar</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td class="ps-4">Kas</td>
                    <td>Rp {{ number_format($kas, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td class="ps-4">Setara Kas</td>
                    <td>Rp {{ number_format($setaraKas, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td class="ps-4">Piutang</td>
                    <td>Rp {{ number_format($piutang, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td class="ps-4">Penyisihan Piutang</td>
                    <td>Rp {{ number_format($penyisihanPiutang, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>7</td>
                    <td class="ps-4">Persediaan</td>
                    <td>Rp {{ number_format($persediaan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>8</td>
                    <td class="ps-4">Perlengkapan</td>
                    <td>Rp {{ number_format($perlengkapan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>9</td>
                    <td class="ps-4">Pembayaran Dimuka</td>
                    <td>Rp {{ number_format($pembayaranDimuka, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>10</td>
                    <td class="ps-4">Aset Lancar Lainnya</td>
                    <td>Rp {{ number_format($asetLancarLainnya, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>11</td>
                    <td class="ps-4">RK Pusat</td>
                    <td>Rp {{ number_format($rkPusat, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>12</td>
                    <td><strong>Total Aset Lancar</strong></td>
                    <td><strong>Rp {{ number_format($totalAsetLancar, 0, ',', '.') }}</strong></td>
                </tr>
                
                <!-- Investasi -->
                <tr>
                    <td>13</td>
                    <td><strong>Investasi</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>14</td>
                    <td class="ps-4">Investasi</td>
                    <td>Rp {{ number_format($investasi, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>15</td>
                    <td><strong>Total Investasi</strong></td>
                    <td><strong>Rp {{ number_format($totalInvestasi, 0, ',', '.') }}</strong></td>
                </tr>
                
                <!-- Aset Tetap -->
                <tr>
                    <td>16</td>
                    <td><strong>Aset Tetap</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>17</td>
                    <td class="ps-4">Tanah</td>
                    <td>Rp {{ number_format($tanah, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>18</td>
                    <td class="ps-4">Kendaraan</td>
                    <td>Rp {{ number_format($kendaraan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>19</td>
                    <td class="ps-4">Peralatan dan Mesin</td>
                    <td>Rp {{ number_format($peralatanMesin, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>20</td>
                    <td class="ps-4">Meubelair</td>
                    <td>Rp {{ number_format($meubelair, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>21</td>
                    <td class="ps-4">Gedung dan Bangunan</td>
                    <td>Rp {{ number_format($gedungBangunan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>22</td>
                    <td class="ps-4">Konstruksi Dalam Pengerjaan</td>
                    <td>Rp {{ number_format($konstruksiPengerjaan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>23</td>
                    <td class="ps-4">Akumulasi Penyusutan Aset Tetap</td>
                    <td>Rp {{ number_format($akumulasiPenyusutan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>24</td>
                    <td class="ps-4">Aset Tetap Lainnya</td>
                    <td>Rp {{ number_format($asetTetapLainnya, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>25</td>
                    <td><strong>Total Aset Tetap</strong></td>
                    <td><strong>Rp {{ number_format($totalAsetTetap, 0, ',', '.') }}</strong></td>
                </tr>
                
                <!-- Aset Tidak Berwujud -->
                <tr>
                    <td>26</td>
                    <td><strong>Aset Tidak Berwujud</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>27</td>
                    <td class="ps-4">Aset Tidak Berwujud</td>
                    <td>Rp {{ number_format($asetTakBerwujud, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>28</td>
                    <td class="ps-4">Amortisasi Aset Tidak Berwujud</td>
                    <td>Rp {{ number_format($amortisasiAsetTakBerwujud, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>29</td>
                    <td><strong>Total Aset Tidak Berwujud</strong></td>
                    <td><strong>Rp {{ number_format($totalAsetTakBerwujud, 0, ',', '.') }}</strong></td>
                </tr>
                
                <!-- Aset Lain-lain -->
                <tr>
                    <td>30</td>
                    <td><strong>Aset Lain-lain</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>31</td>
                    <td class="ps-4">Aset Lain-lain</td>
                    <td>Rp {{ number_format($asetLainLain, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>32</td>
                    <td class="ps-4">Akumulasi Penyusutan Aset Lain-lain</td>
                    <td>Rp {{ number_format($akumPenyusutanAsetLain, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>33</td>
                    <td><strong>Total Aset Lain-lain</strong></td>
                    <td><strong>Rp {{ number_format($totalAsetLainLain, 0, ',', '.') }}</strong></td>
                </tr>
                
                <!-- TOTAL ASET -->
                <tr class="table-dark text-white">
                    <td>34</td>
                    <td><strong>TOTAL ASET</strong></td>
                    <td><strong>Rp {{ number_format($totalAset, 0, ',', '.') }}</strong></td>
                </tr>
                
                <!-- KEWAJIBAN -->
                <tr class="table-secondary">
                    <td>35</td>
                    <td colspan="2"><strong>KEWAJIBAN</strong></td>
                </tr>
                
                <!-- Kewajiban Jangka Pendek -->
                <tr>
                    <td>36</td>
                    <td><strong>Kewajiban Jangka Pendek</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>37</td>
                    <td class="ps-4">Utang Usaha</td>
                    <td>Rp {{ number_format($utangUsaha, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>38</td>
                    <td class="ps-4">Utang Pajak</td>
                    <td>Rp {{ number_format($utangPajak, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>39</td>
                    <td class="ps-4">Utang Gaji/Upah dan Tunjangan</td>
                    <td>Rp {{ number_format($utangGajiTunjangan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>40</td>
                    <td class="ps-4">Utang Utilitas</td>
                    <td>Rp {{ number_format($utangUtilitas, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>41</td>
                    <td class="ps-4">Utang kepada Pihak Ketiga Jk. Pendek</td>
                    <td>Rp {{ number_format($utangPihakKetigaJkPendek, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>42</td>
                    <td class="ps-4">Utang Jangka Pendek Lainnya</td>
                    <td>Rp {{ number_format($utangJangkaPendekLainnya, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>43</td>
                    <td><strong>Total Kewajiban Jangka Pendek</strong></td>
                    <td><strong>Rp {{ number_format($totalKewajibanJangkaPendek, 0, ',', '.') }}</strong></td>
                </tr>
                
                <!-- Kewajiban Jangka Panjang -->
                <tr>
                    <td>44</td>
                    <td><strong>Kewajiban Jangka Panjang</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>45</td>
                    <td class="ps-4">Utang Ke Bank</td>
                    <td>Rp {{ number_format($utangBank, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>46</td>
                    <td class="ps-4">Utang kepada Pihak Ketiga Jk. Panjang</td>
                    <td>Rp {{ number_format($utangPihakKetigaJkPanjang, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>47</td>
                    <td class="ps-4">Utang Jangka Panjang Lainnya</td>
                    <td>Rp {{ number_format($utangJangkaPanjangLainnya, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>48</td>
                    <td><strong>Total Kewajiban Jangka Panjang</strong></td>
                    <td><strong>Rp {{ number_format($totalKewajibanJangkaPanjang, 0, ',', '.') }}</strong></td>
                </tr>
                
                <!-- TOTAL KEWAJIBAN -->
                <tr class="table-dark text-white">
                    <td>49</td>
                    <td><strong>TOTAL KEWAJIBAN</strong></td>
                    <td><strong>Rp {{ number_format($totalKewajiban, 0, ',', '.') }}</strong></td>
                </tr>
                
                <!-- EKUITAS -->
                <tr class="table-secondary">
                    <td>50</td>
                    <td colspan="2"><strong>EKUITAS</strong></td>
                </tr>
                <tr>
                    <td>51</td>
                    <td class="ps-4">Ekuitas Akhir</td>
                    <td>Rp {{ number_format($ekuitasAkhir, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>52</td>
                    <td class="ps-4">RK Unit Usaha</td>
                    <td>Rp {{ number_format($rkUnitUsaha, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td>53</td>
                    <td><strong>TOTAL EKUITAS</strong></td>
                    <td><strong>Rp {{ number_format($totalEkuitas, 0, ',', '.') }}</strong></td>
                </tr>
                
                <!-- TOTAL KEWAJIBAN DAN EKUITAS -->
                <tr class="table-dark text-white">
                    <td>54</td>
                    <td><strong>TOTAL KEWAJIBAN DAN EKUITAS</strong></td>
                    <td><strong>Rp {{ number_format($totalKewajibanDanEkuitas, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection