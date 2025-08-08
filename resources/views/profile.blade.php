@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center space-x-6">
            <img src="https://www.gravatar.com/avatar/{{ md5(Auth::user()->email) }}?s=100&d=identicon"
                 alt="Avatar"
                 class="w-24 h-24 rounded-full border-2 border-indigo-500">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ Auth::user()->name }}</h2>
                <p class="text-gray-600">{{ Auth::user()->email }}</p>
                <a href="{{ route('profile.edit') }}"
                   class="mt-2 inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                   Edit Profile
                </a>
            </div>
        </div>

        <div class="mt-8">
            <h3 class="text-xl font-semibold mb-4 text-gray-700">Riwayat Reservasi</h3>
            @if($reservations->count())
                <div class="overflow-x-auto">
                    <table class="w-full table-auto border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="px-4 py-2">Tanggal</th>
                                <th class="px-4 py-2">Waktu</th>
                                <th class="px-4 py-2">Layanan</th>
                                <th class="px-4 py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservations as $res)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $res->reservation_date }}</td>
                                    <td class="px-4 py-2">{{ $res->reservation_time }}</td>
                                    <td class="px-4 py-2">{{ $res->service->name ?? '-' }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 text-sm rounded 
                                            @if($res->status === 'confirmed') bg-green-100 text-green-600
                                            @elseif($res->status === 'pending') bg-yellow-100 text-yellow-600
                                            @else bg-gray-100 text-gray-600 @endif">
                                            {{ ucfirst($res->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-600">Belum ada reservasi.</p>
            @endif
        </div>
    </div>
</div>
@endsection
