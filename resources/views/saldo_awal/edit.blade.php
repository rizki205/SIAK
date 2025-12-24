@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Saldo Awal Kas</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('saldo_awal.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group row">
                    <label for="tahun" class="col-md-3 col-form-label text-md-right">Tahun</label>
                    <div class="col-md-6">
                        <input type="number" class="form-control" id="tahun" name="tahun" 
                               value="{{ old('tahun', $saldoAwal->tahun) }}" min="2000" max="2100" required>
                        @error('tahun')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <div class="form-group row">
                    <label for="jumlah" class="col-md-3 col-form-label text-md-right">Saldo Awal Kas</label>
                    <div class="col-md-6">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" class="form-control" id="jumlah" name="jumlah" 
                                   value="{{ old('jumlah', $saldoAwal->jumlah) }}" min="0" step="1" required>
                        </div>
                        @error('jumlah')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <div class="form-group row mb-0">
                    <div class="col-md-6 offset-md-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('arus_kas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Laporan
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection