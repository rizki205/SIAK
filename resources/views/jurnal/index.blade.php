@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Jurnal</h2>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('jurnal.create') }}" class="btn btn-primary mb-3">Tambah Jurnal</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>No Bukti</th>
                <th>Keterangan</th>
                <th>Arus Kas</th>
                <th>Debit</th>
                <th>Kredit</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($jurnals as $jurnal)
            <tr>
                <td>{{ $jurnal->tanggal }}</td>
                <td>{{ $jurnal->no_bukti }}</td>
                <td>{{ $jurnal->keterangan }}</td>
                <td>{{ $jurnal->arus_kas }}</td>
                <td>
                    @foreach ($jurnal->details->where('tipe', 'debit') as $detail)
                        {{ $detail->akun }}: Rp {{ number_format($detail->jumlah, 0, ',', '.') }}<br>
                    @endforeach
                    <strong>Total: Rp {{ number_format($jurnal->totalDebit(), 0, ',', '.') }}</strong>
                </td>
                <td>
                    @foreach ($jurnal->details->where('tipe', 'kredit') as $detail)
                        {{ $detail->akun }}: Rp {{ number_format($detail->jumlah, 0, ',', '.') }}<br>
                    @endforeach
                    <strong>Total: Rp {{ number_format($jurnal->totalKredit(), 0, ',', '.') }}</strong>
                </td>
                @if(auth()->user()->role === 'admin')
                    <td>
                        <a href="{{ route('jurnal.edit', $jurnal->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('jurnal.destroy', $jurnal->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus jurnal ini?')">Hapus</button>
                        </form>
                    </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection