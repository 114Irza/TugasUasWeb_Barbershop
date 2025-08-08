@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Reservasi</h1>
        <a href="{{ route('reservations.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow transition">
            + Buat Reservasi
        </a>
    </div>

    <div class="bg-white p-4 rounded-lg shadow-sm mb-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <input type="text" name="search" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring focus:border-blue-400" placeholder="Cari nama pelanggan...">
            <input type="date" name="date" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring focus:border-blue-400">
            <select name="service" class="border border-gray-300 rounded px-3 py-2 w-full focus:ring focus:border-blue-400">
                <option value="">-- Pilih Layanan --</option>
                <!-- Tambahkan opsi layanan di sini -->
            </select>
            <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white rounded px-4 py-2 transition">
                Filter
            </button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border rounded-lg shadow-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="text-left px-6 py-3 font-semibold text-sm">Nama Pelanggan</th>
                    <th class="text-left px-6 py-3 font-semibold text-sm">Layanan</th>
                    <th class="text-left px-6 py-3 font-semibold text-sm">Tanggal</th>
                    <th class="text-left px-6 py-3 font-semibold text-sm">Waktu</th>
                    <th class="text-left px-6 py-3 font-semibold text-sm">Status</th>
                    <th class="text-center px-6 py-3 font-semibold text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse ($reservations as $reservation)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="px-6 py-4">{{ $reservation->user->name }}</td>
                    <td class="px-6 py-4">{{ $reservation->service->name }}</td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}</td>
                    <td class="px-6 py-4">{{ $reservation->reservation_time }}</td>
                    <td class="px-6 py-4">
                        @php $status = strtolower($reservation->status); @endphp
                        @if ($status === 'pending')
                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Pending</span>
                        @elseif ($status === 'confirmed')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Confirmed</span>
                        @elseif ($status === 'cancelled')
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">Cancelled</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="{{ route('reservations.edit', $reservation->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm transition">Edit</a>
                        <form action="{{ route('reservations.destroy', $reservation->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus reservasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada data reservasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
