<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laptop;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LaptopApiController extends Controller
{
    // GET: Mengambil seluruh data laptop
    public function index()
    {
        $laptops = Laptop::orderBy('id', 'desc')->get();

        return response()->json([
            'data' => $laptops
        ], 200);
    }

    // Aturan validasi untuk data laptop
    private function validationRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],

            'brand' => ['required', 'string', 'max:255'],

            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99'
            ],

            'thumbnail' => [
                'required',
                'url',
                'max:255'
            ],

            'description' => [
                'required',
                'string'
            ],

            'specs' => [
                'required',
                'string',
                'max:255'
            ],

            'status' => [
                'required',
                Rule::in([
                    'Tersedia',
                    'Pre-Order',
                    'Habis'
                ])
            ],
        ];
    }

    // POST: Menambahkan laptop
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules()
        );

        $laptop = Laptop::create($validated);

        return response()->json([
            'message' => 'Laptop berhasil ditambahkan.',
            'data' => $laptop
        ], 201);
    }

    // PUT: Memperbarui laptop
    public function update(Request $request, string $id)
    {
        $laptop = Laptop::findOrFail($id);

        $validated = $request->validate(
            $this->validationRules()
        );

        $laptop->update($validated);

        return response()->json([
            'message' => 'Laptop berhasil diperbarui.',
            'data' => $laptop
        ], 200);
    }

    // DELETE: Menghapus laptop
    public function destroy(string $id)
    {
        $laptop = Laptop::findOrFail($id);

        $laptop->delete();

        return response()->json([
            'message' => 'Laptop berhasil dihapus.'
        ], 200);
    }
}
