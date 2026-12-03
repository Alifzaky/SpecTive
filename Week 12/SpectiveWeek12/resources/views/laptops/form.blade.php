<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $laptop ? 'Edit Laptop' : 'Tambah Laptop' }} | SpecTive</title>
    <link rel="stylesheet" href="{{ asset('css/output.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="min-h-screen bg-[#0b0f19] text-slate-200 antialiased">
    @php($isEdit = $laptop !== null)

    <div class="max-w-4xl mx-auto px-4 sm:px-8 py-10">
        <a href="{{ route('laptops.manage') }}" class="inline-flex items-center gap-2 text-sm text-sky-400 hover:text-sky-300 mb-6">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Kelola Laptop
        </a>

        <div class="bg-[#161e2e] border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
            <div class="mb-7">
                <span class="text-xs font-bold uppercase tracking-widest text-sky-400">SPECTIVE · DATA LAPTOP</span>
                <h1 class="text-2xl sm:text-3xl font-black text-white mt-2">
                    {{ $isEdit ? 'Edit Data Laptop' : 'Tambah Laptop Baru' }}
                </h1>
                <p class="text-sm text-slate-400 mt-2">
                    Isi informasi laptop dan unggah gambar dengan ukuran maksimal 2 MB.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-500/40 bg-red-500/10 p-4 text-sm text-red-300">
                    <p class="font-bold mb-2">Data belum dapat disimpan:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ $isEdit ? route('laptops.update', $laptop) : route('laptops.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-5"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="title" class="block text-sm font-semibold text-slate-200 mb-2">Nama Laptop</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $laptop->title ?? '') }}" required
                            class="w-full rounded-lg border border-slate-700 bg-[#0b0f19] px-4 py-3 text-sm text-white focus:border-sky-500 focus:outline-none">
                        @error('title') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="brand" class="block text-sm font-semibold text-slate-200 mb-2">Merek</label>
                        <input type="text" id="brand" name="brand" value="{{ old('brand', $laptop->brand ?? '') }}" required
                            placeholder="Contoh: ASUS, Lenovo, Apple"
                            class="w-full rounded-lg border border-slate-700 bg-[#0b0f19] px-4 py-3 text-sm text-white focus:border-sky-500 focus:outline-none">
                        @error('brand') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="price" class="block text-sm font-semibold text-slate-200 mb-2">Harga (USD)</label>
                        <input type="number" id="price" name="price" value="{{ old('price', $laptop->price ?? '') }}" min="0" step="0.01" required
                            class="w-full rounded-lg border border-slate-700 bg-[#0b0f19] px-4 py-3 text-sm text-white focus:border-sky-500 focus:outline-none">
                        @error('price') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-slate-200 mb-2">Status</label>
                        <select id="status" name="status" required
                            class="w-full rounded-lg border border-slate-700 bg-[#0b0f19] px-4 py-3 text-sm text-white focus:border-sky-500 focus:outline-none">
                            <option value="Tersedia" @selected(old('status', $laptop->status ?? 'Tersedia') === 'Tersedia')>Tersedia</option>
                            <option value="Pre-Order" @selected(old('status', $laptop->status ?? '') === 'Pre-Order')>Pre-Order</option>
                            <option value="Habis" @selected(old('status', $laptop->status ?? '') === 'Habis')>Habis</option>
                        </select>
                        @error('status') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="specs" class="block text-sm font-semibold text-slate-200 mb-2">Spesifikasi Singkat</label>
                    <input type="text" id="specs" name="specs" value="{{ old('specs', $laptop->specs ?? '') }}" required
                        placeholder="Contoh: 16GB RAM | 512GB SSD"
                        class="w-full rounded-lg border border-slate-700 bg-[#0b0f19] px-4 py-3 text-sm text-white focus:border-sky-500 focus:outline-none">
                    @error('specs') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-200 mb-2">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" required
                        class="w-full rounded-lg border border-slate-700 bg-[#0b0f19] px-4 py-3 text-sm text-white focus:border-sky-500 focus:outline-none">{{ old('description', $laptop->description ?? '') }}</textarea>
                    @error('description') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-semibold text-slate-200 mb-2">Gambar Laptop</label>
                    <input type="file" id="image" name="image" accept="image/*" @required(!$isEdit)
                        class="block w-full rounded-lg border border-slate-700 bg-[#0b0f19] px-3 py-3 text-sm text-slate-300 file:mr-3 file:rounded-md file:border-0 file:bg-sky-500 file:px-4 file:py-2 file:font-bold file:text-slate-950">
                    <p class="text-xs text-slate-400 mt-2">
                        Format gambar umum seperti JPG, PNG, atau WEBP. Ukuran maksimal 2048 KB.
                        @if ($isEdit) Kosongkan jika tidak ingin mengganti gambar saat ini. @else Gambar wajib diunggah. @endif
                    </p>
                    @error('image') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror

                    @if ($isEdit && ($laptop->image || $laptop->thumbnail))
                        <div class="mt-4">
                            <p class="text-xs text-slate-400 mb-2">Gambar saat ini:</p>
                            <img
                                src="{{ $laptop->image ? asset('storage/' . $laptop->image) : $laptop->thumbnail }}"
                                alt="{{ $laptop->title }}"
                                class="h-36 w-48 rounded-xl border border-slate-700 bg-white object-contain p-2"
                            >
                        </div>
                    @endif
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-slate-800">
                    <a href="{{ route('laptops.manage') }}" class="rounded-lg border border-slate-700 px-5 py-3 text-center text-sm font-semibold text-slate-300 hover:bg-slate-800">
                        Batal
                    </a>
                    <button type="submit" class="rounded-lg bg-sky-500 px-6 py-3 text-sm font-black text-slate-950 hover:bg-sky-400">
                        <i class="fa-solid fa-floppy-disk mr-2"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Laptop' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
