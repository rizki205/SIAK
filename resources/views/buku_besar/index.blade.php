@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Buku Besar</h2>

    <!-- Filter Akun -->
    <form action="{{ route('buku_besar.index') }}" method="GET" class="mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label for="akun" class="form-label">Filter Akun:</label>
                <select name="akun" id="akun" class="form-select">
                    <option value="">Semua Akun</option>
                    @foreach($akunList as $akun)
                        <option value="{{ $akun }}" {{ request('akun') == $akun ? 'selected' : '' }}>
                            {{ $akun }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </div>
    </form>

    <!-- Tabel Buku Besar -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>No Bukti</th>
                    <th>Akun</th>
                    <th class="text-end">Debit</th>
                    <th class="text-end">Kredit</th>
                    <th class="text-end">Saldo</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukuBesar as $item)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}</td>
                    <td>{{ $item['no_bukti'] }}</td>
                    <td>{{ $item['akun'] }}</td>
                    <td class="text-end">{{ $item['debit'] > 0 ? 'Rp ' . number_format($item['debit'], 0, ',', '.') : '-' }}</td>
                    <td class="text-end">{{ $item['kredit'] > 0 ? 'Rp ' . number_format($item['kredit'], 0, ',', '.') : '-' }}</td>
                    <td class="text-end fw-bold {{ $item['saldo'] >= 0 ? 'text-success' : 'text-danger' }}">
                        Rp {{ number_format(abs($item['saldo']), 0, ',', '.' )}}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data buku besar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection