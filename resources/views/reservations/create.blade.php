@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-blue-100 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-xl p-8">
        <h1 class="text-3xl font-bold text-blue-700 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            Buat Reservasi
        </h1>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md border border-green-300 shadow">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md border border-red-300 shadow">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('reservations.store') }}" method="POST" class="space-y-6 animate-fade-in">
            @csrf

            <!-- Layanan -->
            <div>
                <label for="service_id" class="block text-sm font-semibold text-gray-700 mb-1">Layanan</label>
                <div class="relative">
                    <select name="service_id" id="service_id" class="block w-full pl-4 pr-10 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700">
                        <option value="">-- Pilih Layanan --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->name }} - Rp{{ number_format($service->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
                @error('service_id')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal -->
            <div>
                <label for="reservation_date" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Reservasi</label>
                <input type="date" name="reservation_date" id="reservation_date"
                       class="block w-full pl-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700"
                       value="{{ old('reservation_date') }}">
                @error('reservation_date')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jam -->
            <div>
                <label for="reservation_time" class="block text-sm font-semibold text-gray-700 mb-1">Jam Reservasi</label>
                <select name="reservation_time" id="reservation_time"
                        class="block w-full pl-4 pr-10 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700">
                    <option value="">-- Pilih Jam --</option>
                    @for ($i = 9; $i <= 18; $i++)
                        @php
                            $time = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00';
                        @endphp
                        <option value="{{ $time }}" {{ old('reservation_time') == $time ? 'selected' : '' }}>
                            {{ $time }}
                        </option>
                    @endfor
                </select>
                @error('reservation_time')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('reservations.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800 underline">Batal</a>
                <button type="submit"
                        class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-2 rounded-md shadow-md hover:shadow-lg transition-all hover:from-blue-600 hover:to-indigo-700">
                    Simpan Reservasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
