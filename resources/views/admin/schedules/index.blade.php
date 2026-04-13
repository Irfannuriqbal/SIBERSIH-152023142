@extends('layouts.app')

@section('title', 'Kelola Jadwal Pengangkutan')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">📅 Kelola Jadwal Pengangkutan</h1>
        <a href="{{ route('admin.schedules.create') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
            ➕ Tambah Jadwal Baru
        </a>
    </div>

    <!-- DAFTAR JADWAL -->
    @if($schedules->count() > 0)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">ID</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Area</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal Pengangkutan</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($schedules as $schedule)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-600">#{{ $schedule->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 font-semibold">{{ $schedule->area }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">
                                {{ $schedule->pickup_date->format('d M Y') }}
                                <br>
                                <span class="text-xs text-gray-500">{{ $schedule->pickup_date->translatedFormat('l') }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($schedule->description, 30) }}</td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.schedules.edit', $schedule) }}" class="bg-yellow-600 text-white px-3 py-1 rounded hover:bg-yellow-700 text-xs">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-gray-100 rounded-lg p-12 text-center">
            <p class="text-gray-600 text-lg mb-4">Belum ada jadwal pengangkutan apapun.</p>
            <a href="{{ route('admin.schedules.create') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 inline-block">
                ➕ Buat Jadwal Pertama
            </a>
        </div>
    @endif
</div>
@endsection
