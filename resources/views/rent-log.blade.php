@extends('layouts.mainlayout')

@section('title', 'Rekap Rent Log')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h2 class="fw-bold text-dark">Rekapan Peminjaman Buku</h2>
    <a href="{{ route('rentlog.downloadPdf') }}" class="btn btn-danger">
        <i class="bi bi-download"></i> Download Laporan Rekapan PDF
    </a>
</div>

<form action="" method="get" class="mb-5">
    <div class="row g-3">
        {{-- Filter Bulan --}}
        <div class="col-12 col-sm-6 col-md-4">
            <select name="month" class="form-control">
                <option value="">All Months</option>
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
        </div>

        {{-- Pencarian Judul --}}
        <div class="col-12 col-md-4">
            <div class="input-group">
                {{-- <input type="text" name="title" class="form-control" placeholder="cari berdasarkan tanggal"
                       value="{{ request('title') }}"> --}}
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
        </div>
    </div>
</form>

{{-- Rekapan Mingguan --}}
<div class="my-4">
    <h4>Rekapan Mingguan</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Minggu Ke-</th>
                <th>Tahun</th>
                <th>Total Peminjaman</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($weeklyLogs as $log)
                <tr>
                    <td>{{ $log->week_number }}</td>
                    <td>{{ $log->year }}</td>
                    <td>{{ $log->total_rent }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Tidak ada data rekapan mingguan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Rekapan Bulanan --}}
<div class="my-4">
    <h4>Rekapan Bulanan</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Total Peminjaman</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($monthlyLogs as $log)
                <tr>
                    <td>{{ \Carbon\Carbon::createFromDate($log->year, $log->month, 1)->translatedFormat('F') }}</td>
                    <td>{{ $log->year }}</td>
                    <td>{{ $log->total_rent }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Tidak ada data rekapan bulanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
