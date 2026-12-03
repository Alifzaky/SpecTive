<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Laptop | SpecTive</title>
    <link rel="stylesheet" href="{{ asset('css/output.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="min-h-screen bg-[#0b0f19] text-slate-200 antialiased">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-sky-400 hover:text-sky-300 mb-4">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke halaman utama
                </a>
                <p class="text-xs font-bold uppercase tracking-widest text-sky-400">SPECTIVE · ADMINISTRASI</p>
                <h1 class="text-3xl sm:text-4xl font-black text-white mt-2">Kelola Data Laptop</h1>
                <p class="text-sm text-slate-400 mt-2">Tambah, edit, dan hapus laptop yang tampil pada katalog utama.</p>
            </div>

            <a href="{{ route('laptops.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-500 px-5 py-3 text-sm font-black text-slate-950 hover:bg-sky-400">
                <i class="fa-solid fa-plus"></i> Tambah Laptop
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between gap-3 mb-5">
            <p class="text-sm text-slate-400">Total data: <strong class="text-white">{{ $laptops->count() }} laptop</strong></p>
            <a href="{{ route('home') }}#katalog" class="text-sm text-sky-400 hover:text-sky-300">Lihat katalog <i class="fa-solid fa-arrow-up-right-from-square ml-1"></i></a>
        </div>

        @if ($laptops->isEmpty())
            <div class="rounded-2xl border border-slate-800 bg-[#161e2e] p-10 text-center">
                <i class="fa-solid fa-laptop text-4xl text-slate-500 mb-4"></i>
                <h2 class="text-xl font-bold text-white">Belum ada data laptop</h2>
                <p class="text-sm text-slate-400 mt-2">Tambahkan laptop pertama untuk mengisi katalog.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach ($laptops as $laptop)
                    <article class="overflow-hidden rounded-2xl border border-slate-800 bg-[#161e2e] shadow-lg">
                        <div class="h-44 bg-white flex items-center justify-center p-4">
                            <img
                                src="{{ $laptop->image ? asset('storage/' . $laptop->image) : $laptop->thumbnail }}"
                                alt="{{ $laptop->title }}"
                                class="h-full max-w-full object-contain"
                            >
                        </div>

                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <span class="rounded-md bg-sky-500/10 px-2 py-1 text-[10px] font-bold uppercase text-sky-400">{{ $laptop->brand }}</span>
                                <span class="text-xs text-slate-400">{{ $laptop->status }}</span>
                            </div>
                            <h2 class="mt-3 font-bold text-white">{{ $laptop->title }}</h2>
                            <p class="mt-2 text-xs text-slate-400">{{ $laptop->specs }}</p>
                            <p class="mt-3 text-lg font-black text-sky-400">{{ $laptop->formatted_price }}</p>
                            <p class="mt-3 min-h-10 text-xs leading-relaxed text-slate-400">{{ $laptop->description }}</p>

                            <div class="mt-5 grid grid-cols-2 gap-3 border-t border-slate-800 pt-4">
                                <a href="{{ route('laptops.edit', $laptop) }}" class="rounded-lg border border-sky-500/40 px-3 py-2.5 text-center text-xs font-bold text-sky-400 hover:bg-sky-500/10">
                                    <i class="fa-solid fa-pen mr-1"></i> Edit
                                </a>
                                <form action="{{ route('laptops.destroy', $laptop) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data laptop ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full rounded-lg border border-red-500/40 px-3 py-2.5 text-xs font-bold text-red-400 hover:bg-red-500/10">
                                        <i class="fa-solid fa-trash mr-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
