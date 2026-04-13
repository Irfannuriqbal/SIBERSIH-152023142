@extends('layouts.app')

@section('title', 'Buat Jadwal Pengangkutan')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">📅 Buat Jadwal Pengangkutan Baru</h1>

    <div class="bg-white rounded-lg shadow-md p-8">
        <!-- FORM BUAT JADWAL -->
        <form action="{{ route('admin.schedules.store') }}" method="POST">
            @csrf

            <!-- AREA -->
            <div class="mb-6">
                <label for="area" class="block text-sm font-semibold text-gray-700 mb-2">
                    Area/Wilayah <span class="text-red-600">*</span>
                </label>
                <input 
                    type="text" 
                    id="area" 
                    name="area" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('area') border-red-500 @enderror"
                    placeholder="Contoh: Jakarta Pusat, Kodya Bandung"
                    value="{{ old('area') }}"
                >
                @error('area')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- PICKUP DATE -->
            <div class="mb-6">
                <label for="pickup_date" class="block text-sm font-semibold text-gray-700 mb-2">
                    Tanggal Pengangkutan <span class="text-red-600">*</span>
                </label>
                <input 
                    type="date" 
                    id="pickup_date" 
                    name="pickup_date" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('pickup_date') border-red-500 @enderror"
                    value="{{ old('pickup_date') }}"
                >
                @error('pickup_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- DESCRIPTION -->
            <div class="mb-6">
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                    Keterangan (Opsional)
                </label>
                <textarea 
                    id="description" 
                    name="description" 
                    rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('description') border-red-500 @enderror"
                    placeholder="Contoh: Pengangkutan dilakukan pada pukul 07:00 - 12:00. Silakan kumpulkan sampah di lokasi yang mudah diakses."
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- BUTTONS -->
            <div class="flex gap-4">
                <button 
                    type="submit" 
                    class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold transition"
                >
                    ✅ Buat Jadwal
                </button>
                <a href="{{ route('admin.schedules.index') }}" class="flex-1 bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 font-semibold transition text-center">
                    ❌ Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
