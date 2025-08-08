@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded mt-8">
    <h2 class="text-xl font-bold text-gray-800 mb-6">
        {{ isset($reservation) ? 'Edit Reservasi' : 'Buat Reservasi' }}
    </h2>

    <form method="POST" action="{{ isset($reservation) ? route('reservations.update', $reservation) : route('reservations.store') }}">
        @csrf
        @if(isset($reservation))
            @method('PUT')
        @endif

        {{-- Nama Pelanggan --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Nama Pelanggan</label>
            <input type="text" name="customer_name" value="{{ old('customer_name', $reservation->customer_name ?? '') }}"
                   class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring focus:border-blue-300">
            @error('customer_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Layanan --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Layanan</label>
            <select name="service_id"
                    class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring focus:border-blue-300">
                <option value="">-- Pilih Layanan --</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" {{ old('service_id', $reservation->service_id ?? '') == $service->id ? 'selected' : '' }}>
                        {{ $service->name }}
                    </option>
                @endforeach
            </select>
            @error('service_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tanggal --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Tanggal</label>
            <input type="date" name="date" value="{{ old('date', $reservation->date ?? '') }}"
                   class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring focus:border-blue-300">
            @error('date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Waktu --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Waktu</label>
            <select name="time"
                    class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring focus:border-blue-300">
                <option value="">-- Pilih Waktu --</option>
                @for ($i = 9; $i <= 18; $i++)
                    @php
                        $hour = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00';
                    @endphp
                    <option value="{{ $hour }}" {{ old('time', $reservation->time ?? '') == $hour ? 'selected' : '' }}>
                        {{ $hour }}
                    </option>
                @endfor
            </select>
            @error('time')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status (optional untuk edit) --}}
        @if (isset($reservation))
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Status</label>
            <select name="status"
                    class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring focus:border-blue-300">
                @foreach (['pending', 'selesai', 'batal'] as $status)
                    <option value="{{ $status }}" {{ $reservation->status == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif

        {{-- Tombol --}}
        <div class="flex justify-end gap-2 mt-6">
            <a href="{{ route('reservations.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                {{ isset($reservation) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@endsection