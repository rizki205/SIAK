@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card border-0 shadow-sm rounded-lg">
        <!-- Header Biru -->
        <div class="card-header bg-primary text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>Log Aktivitas Sistem
                </h5>
            </div>
        </div>

        <!-- Body Table -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <!-- Header Table -->
                    <thead class="bg-blue-light">
                        <tr>
                            <th class="text-center ps-3" width="15%">Waktu</th>
                            <th width="15%">Pengguna</th>
                            <th width="15%">Aksi</th>
                            <th width="25%">Deskripsi</th>
                            <th width="30%" class="pe-3">Detail</th>
                        </tr>
                    </thead>
                    
                    <!-- Body Table -->
                    <tbody>
                        @forelse ($logs as $log)
                        @php
                            $noBukti = '';
                            if (preg_match('/No Bukti: (.*)/', $log->description, $matches)) {
                                $noBukti = trim($matches[1]);
                            }
                            $jurnal = $jurnals[$noBukti] ?? null;
                            $isSaldoChange = str_contains($log->action, 'Saldo Awal');
                        @endphp
                        
                        <tr class="{{ $isSaldoChange ? 'bg-yellow-light' : '' }}">
                            <!-- Kolom Waktu -->
                            <td class="text-center ps-3 text-gray-700 small">
                                <div>{{ $log->created_at->format('d/m/Y') }}</div>
                                <div class="fw-semibold">{{ $log->created_at->format('H:i') }}</div>
                            </td>
                            
                            <!-- Kolom Pengguna -->
                            <td class="text-gray-700 small">
                                {{ $log->user->name }}
                            </td>
                            
                            <!-- Kolom Aksi -->
                            <td class="text-gray-700 small">
                                {{ $log->action }}
                            </td>
                            
                            <!-- Kolom Deskripsi -->
                            <td class="text-gray-700 small">
                                {{ Str::limit($log->description, 40) }}
                                @if(strlen($log->description) > 40)
                                <a href="#" data-bs-toggle="tooltip" title="{{ $log->description }}">
                                    <i class="fas fa-info-circle text-gray-500 ms-1"></i>
                                </a>
                                @endif
                            </td>
                            
                            <!-- Kolom Detail -->
                            <td class="pe-3 small">
                                @if($jurnal)
                                    <div class="border-start border-gray-300 ps-2">
                                        <div class="d-flex justify-content-between text-gray-700 mb-1">
                                            <span>No. Bukti:</span>
                                            <strong>{{ $jurnal->no_bukti }}</strong>
                                        </div>
                                        @foreach($jurnal->details as $detail)
                                        <div class="d-flex justify-content-between text-gray-700">
                                            <span class="text-truncate" style="max-width: 60%">{{ $detail->akun }}</span>
                                            <span class="{{ $detail->tipe === 'debit' ? 'text-success' : 'text-danger' }}">
                                                Rp{{ number_format($detail->jumlah, 0, ',', '.') }} 
                                                <span class="badge {{ $detail->tipe === 'debit' ? 'bg-success-light' : 'bg-danger-light' }} p-1">
                                                    {{ strtoupper($detail->tipe) }}
                                                </span>
                                            </span>
                                        </div>
                                        @endforeach
                                    </div>
                                @elseif($isSaldoChange)
                                    <div class="bg-white p-1 rounded border">
                                        <div class="d-flex justify-content-between text-gray-700">
                                            <span>Lama:</span>
                                            <span class="text-danger fw-semibold">
                                                {{ explode('dari Rp', $log->description)[1] ?? 'N/A' }}
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between text-gray-700">
                                            <span>Baru:</span>
                                            <span class="text-success fw-semibold">
                                                {{ explode('menjadi Rp', $log->description)[1] ?? 'N/A' }}
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500 small">
                                <i class="fas fa-info-circle me-1"></i>Tidak ada log aktivitas
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Footer dengan Pagination -->
            <div class="card-footer bg-white border-top py-2">
                <div class="d-flex justify-content-between align-items-center text-gray-700 small">
                    <div>
                        Menampilkan {{ $logs->firstItem() }} - {{ $logs->lastItem() }} dari {{ $logs->total() }} log
                    </div>
                    <div class="pagination-container">
                        {{ $logs->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Ukuran Font dan Spacing */
    .small {
        font-size: 0.75rem !important;
    }
    .table-sm td, .table-sm th {
        padding: 0.4rem 0.5rem;
    }
    
    /* Warna Text */
    .text-gray-500 {
        color: #6b7280;
    }
    .text-gray-700 {
        color: #374151;
    }
    
    /* Warna Background */
    .bg-blue-light {
        background-color: #f8fafc;
    }
    .bg-yellow-light {
        background-color: #fffbeb;
    }
    .bg-success-light {
        background-color: #f0fdf4;
        color: #166534;
        border: 1px solid #dcfce7;
    }
    .bg-danger-light {
        background-color: #fef2f2;
        color: #991b1b;
        border: 1px solid #fee2e2;
    }
    
    /* Table styling */
    .table {
        font-size: 0.75rem;
    }
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #374151;
        background-color: #f8fafc;
    }
    .card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.05);
    }
    .badge {
        font-weight: 500;
        padding: 0.25em 0.4em;
    }
    
    /* Custom Pagination */
    .pagination-container .pagination {
        margin: 0;
    }
    .pagination-container .page-item .page-link {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
        line-height: 1.5;
        color: #4b5563;
        background-color: #fff;
        border: 1px solid #e5e7eb;
    }
    .pagination-container .page-item.active .page-link {
        color: #fff;
        background-color: #3b82f6;
        border-color: #3b82f6;
    }
    .pagination-container .page-item.disabled .page-link {
        color: #9ca3af;
        background-color: #fff;
        border-color: #e5e7eb;
    }
    .pagination-container .page-item:not(.active):not(.disabled) .page-link:hover {
        background-color: #f3f4f6;
    }
</style>
@endpush

@push('scripts')
<script>
    // Aktifkan tooltip
    $(function () {
        $('[data-bs-toggle="tooltip"]').tooltip({
            trigger: 'hover'
        })
    })
</script>
@endpush
@endsection