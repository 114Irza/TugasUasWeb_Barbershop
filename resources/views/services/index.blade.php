@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Manajemen Layanan</h1>
        <a href="{{ route('services.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow">
            + Tambah Layanan
        </a>
    </div>

    <form method="GET" action="{{ route('services.index') }}" class="mb-4 flex items-center gap-3">
        <input type="text" name="search" placeholder="Cari layanan..."
            class="w-full md:w-1/3 px-4 py-2 rounded border border-gray-300 shadow-sm focus:outline-none focus:ring focus:border-blue-300"
            value="{{ request('search') }}">
        <button type="submit"
            class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-900">Cari</button>
    </form>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-100 text-gray-700 font-semibold text-left">
                <tr>
                    <th class="px-6 py-4">Nama</th>
                    <th class="px-6 py-4">Deskripsi</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse ($services as $service)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $service->name }}</td>
                    <td class="px-6 py-4">{{ $service->description }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 flex gap-2 justify-center">
                        <a href="{{ route('services.edit', $service) }}"
                            class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                        <form action="{{ route('services.destroy', $service) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-gray-500 py-8">Tidak ada layanan ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
