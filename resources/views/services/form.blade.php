@csrf

<div class="mb-4">
    <label class="block text-gray-700">Nama Layanan</label>
    <input type="text" name="name" value="{{ old('name', $service->name ?? '') }}"
           class="w-full border rounded p-2 @error('name') border-red-500 @enderror" required>
    @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label class="block text-gray-700">Deskripsi</label>
    <textarea name="description" rows="3"
              class="w-full border rounded p-2 @error('description') border-red-500 @enderror">{{ old('description', $service->description ?? '') }}</textarea>
    @error('description') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label class="block text-gray-700">Harga</label>
    <input type="number" name="price" step="0.01" min="0" value="{{ old('price', $service->price ?? '') }}"
           class="w-full border rounded p-2 @error('price') border-red-500 @enderror" required>
    @error('price') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
</div>

<div class="flex justify-end">
    <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        {{ $submit ?? 'Simpan' }}
    </button>
</div>
