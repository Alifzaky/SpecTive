<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LaptopController extends Controller
{
    // Halaman utama SpecTive.
    public function index(): View
    {
        $laptops = Laptop::orderByDesc('id')->get();

        return view('home', compact('laptops'));
    }

    // Halaman daftar data untuk mengelola laptop.
    public function manage(): View
    {
        $laptops = Laptop::orderByDesc('id')->get();

        return view('laptops.manage', compact('laptops'));
    }

    // Form tambah laptop.
    public function create(): View
    {
        return view('laptops.form', ['laptop' => null]);
    }

    // Menyimpan laptop baru beserta gambar.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            $this->laptopRules(true),
            $this->validationMessages()
        );

        // Ambil file dari input bernama image dan simpan ke storage/app/public/laptops.
        $path = $request->file('image')->store('laptops', 'public');

        if (!$path) {
            return back()
                ->withInput()
                ->withErrors(['image' => 'Gambar gagal disimpan. Silakan coba lagi.']);
        }

        // thumbnail adalah kolom lama dari data DummyJSON.
        // Untuk data baru, gambar lokal menggunakan kolom image.
        unset($validated['image']);
        $validated['image'] = $path;
        $validated['thumbnail'] = '';

        Laptop::create($validated);

        return redirect()
            ->route('laptops.manage')
            ->with('success', 'Data laptop berhasil ditambahkan.');
    }

    // Form edit laptop.
    public function edit(Laptop $laptop): View
    {
        return view('laptops.form', compact('laptop'));
    }

    // Memperbarui data laptop. Gambar boleh tidak diganti saat edit.
    public function update(Request $request, Laptop $laptop): RedirectResponse
    {
        $validated = $request->validate(
            $this->laptopRules(false),
            $this->validationMessages()
        );

        $oldImage = $laptop->image;
        $newImagePath = null;

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('laptops', 'public');

            if (!$newImagePath) {
                return back()
                    ->withInput()
                    ->withErrors(['image' => 'Gambar baru gagal disimpan. Silakan coba lagi.']);
            }

            $validated['image'] = $newImagePath;
        } else {
            // Jangan menimpa path gambar lama jika pengguna tidak memilih file baru.
            unset($validated['image']);
        }

        $laptop->update($validated);

        // Hapus file lama setelah data berhasil diperbarui.
        if ($newImagePath && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('laptops.manage')
            ->with('success', 'Data laptop berhasil diperbarui.');
    }

    // Menghapus data laptop dan file gambar lokalnya.
    public function destroy(Laptop $laptop): RedirectResponse
    {
        if ($laptop->image) {
            Storage::disk('public')->delete($laptop->image);
        }

        $laptop->delete();

        return redirect()
            ->route('laptops.manage')
            ->with('success', 'Data laptop berhasil dihapus.');
    }

    // Aturan validasi yang dipakai form tambah dan edit.
    private function laptopRules(bool $imageRequired): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'description' => ['required', 'string'],
            'specs' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:Tersedia,Pre-Order,Habis'],
            'image' => $imageRequired
                ? ['required', 'image', 'max:2048']
                : ['nullable', 'image', 'max:2048'],
        ];
    }

    // Pesan validasi dalam Bahasa Indonesia.
    private function validationMessages(): array
    {
        return [
            'title.required' => 'Nama laptop wajib diisi.',
            'brand.required' => 'Merek laptop wajib diisi.',
            'price.required' => 'Harga laptop wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'description.required' => 'Deskripsi laptop wajib diisi.',
            'specs.required' => 'Spesifikasi laptop wajib diisi.',
            'status.required' => 'Status laptop wajib dipilih.',
            'status.in' => 'Status yang dipilih tidak tersedia.',
            'image.required' => 'Silakan pilih gambar laptop terlebih dahulu.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2048 KB atau 2 MB.',
        ];
    }
}
