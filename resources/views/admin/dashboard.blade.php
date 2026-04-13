@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">📊 Admin Dashboard</h1>
        <p class="text-gray-600 mt-2">Kelola semua laporan sampah dari masyarakat</p>
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-600 text-sm font-semibold">Total Laporan</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $allReports->count() }}</p>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-6">
            <h3 class="text-yellow-700 text-sm font-semibold">Menunggu</h3>
            <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $waitingCount }}</p>
        </div>
        <div class="bg-blue-50 rounded-lg shadow p-6">
            <h3 class="text-blue-700 text-sm font-semibold">Diproses</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $processCount }}</p>
        </div>
        <div class="bg-green-50 rounded-lg shadow p-6">
            <h3 class="text-green-700 text-sm font-semibold">Selesai</h3>
            <p class="text-3xl font-bold text-green-600 mt-2">{{ $finishCount }}</p>
        </div>
    </div>

    <!-- DAFTAR LAPORAN -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">📋 Semua Laporan</h2>
        </div>

        @if($allReports->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">ID</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Pelapor</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Judul</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Lokasi</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allReports as $report)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-600">#{{ $report->id }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800 font-semibold">{{ $report->user->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-800">{{ Str::limit($report->title, 20) }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ Str::limit($report->location, 15) }}</td>
                                <td class="px-4 py-3 text-sm">
                                    @if($report->status === 'menunggu')
                                        <span class="inline-block bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-semibold">Menunggu</span>
                                    @elseif($report->status === 'diproses')
                                        <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-semibold">Diproses</span>
                                    @else
                                        <span class="inline-block bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">Selesai</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $report->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <!-- UPDATE STATUS -->
                                    <form action="{{ route('admin.reports.updateStatus', $report) }}" method="POST" class="mb-2">
                                        @csrf
                                        @method('PUT')
                                        <div class="flex gap-2">
                                            <select name="status" class="px-2 py-1 border border-gray-300 rounded text-xs focus:outline-none focus:ring-2 focus:ring-green-500">
                                                <option value="menunggu" {{ $report->status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                                <option value="diproses" {{ $report->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                                <option value="selesai" {{ $report->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            </select>
                                            <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700">Update</button>
                                        </div>
                                    </form>

                                    <!-- DELETE -->
                                    <form action="{{ route('admin.reports.delete', $report) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 text-center text-gray-600">
                Belum ada laporan.
            </div>
        @endif
    </div>
</div>
@endsection
