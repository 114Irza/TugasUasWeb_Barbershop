@csrf

<div class="mb-4">
    <label class="block">Layanan</label>
    <select name="service_id" class="w-full border rounded p-2" required>
        @foreach($services as $service)
            <option value="{{ $service->id }}"
                {{ old('service_id', $reservation->service_id ?? '') == $service->id ? 'selected' : '' }}>
                {{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label class="block">Tanggal Reservasi</label>
    <input type="date" name="reservation_date" value="{{ old('reservation_date', $reservation->reservation_date ?? '') }}"
           class="w-full border rounded p-2" required>
</div>

<div class="mb-4">
    <label class="block">Waktu Reservasi</label>
    <input type="time" name="reservation_time" value="{{ old('reservation_time', $reservation->reservation_time ?? '') }}"
           class="w-full border rounded p-2" required>
</div>

@if(isset($reservation))
<div class="mb-4">
    <label class="block">Status</label>
    <select name="status" class="w-full border rounded p-2">
        @foreach(['pending', 'confirmed', 'cancelled'] as $status)
            <option value="{{ $status }}" {{ $reservation->status === $status ? 'selected' : '' }}>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
</div>
@endif

<div class="flex justify-end">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        {{ $submit ?? 'Simpan' }}
    </button>
</div>