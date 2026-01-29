<?php

namespace App\Http\Controllers;

use App\Models\Feeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http; // Diperlukan untuk Facade Http
use Illuminate\Support\Facades\Log; // Diperlukan untuk Facade Log
use Illuminate\Http\Client\RequestException; // Diperlukan untuk menangani error HTTP client

class FeederController extends Controller
{

    public function view()
    {
        $feeders = Feeder::latest()->get();

        // Mengembalikan View Blade Anda, menggunakan nama yang diminta: system.feeder
        return view('system.feeder', compact('feeders'));
    }

    public function token(string $hashid) // Menerima hashid dari URL
    {
        set_time_limit(-1);

        // Menggunakan Trait HasHashid untuk mencari model
        $feeder = Feeder::findByHashid($hashid);

        if (!$feeder) {
            return response()->json(['message' => 'Konfigurasi feeder tidak ditemukan.'], 404);
        }

        $apiUrl = $feeder->url;
        $apiPassword = $feeder->api_password;

        if (empty($apiPassword)) {
            return response()->json(['message' => 'Password API gagal didekripsi atau kosong.'], 500);
        }

        try {
            $response = Http::timeout(28)->post($apiUrl, [
                'act' => 'GetToken',
                'username' => $feeder->username,
                'password' => $apiPassword
            ]);

            if ($response->successful()) {
                return response()->json(
                    [
                        'success' => $feeder->username,
                        'password' => $apiPassword,
                        'data' => $response->json()
                    ],
                );
            } else {
                $statusCode = $response->status();
                $errorMessage = 'API eksternal gagal: ' . $response->body();
                return response()->json(['message' => $errorMessage], $statusCode);
            }
        } catch (RequestException $e) {
            $timeoutMessage = 'Gagal koneksi atau timeout: ' . $e->getMessage();
            return response()->json(['message' => $timeoutMessage], 504);
        }
    }

    public function index()
    {
        $feeders = Feeder::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }

    public function show(Feeder $manage)
    {
        return response()->json([
            'success' => true,
            'data' => $manage,
        ]);
    }

    public function create()
    {
        return response()->json([
            'success' => true,
            'message' => 'Endpoint data form create.',
            'data' => [],
        ]);
    }


    public function edit(Feeder $manage)
    {
        return response()->json([
            'success' => true,
            'message' => 'Endpoint data form edit.',
            'data' => $manage,
        ]);
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kode' => 'required|unique:feeders|max:255',
            'url' => 'required|url',
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:6',
            'is_active' => 'nullable|boolean',
        ]);

        // $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['is_active'] = $request->has('is_active');

        $feeder = Feeder::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Feeder baru berhasil ditambahkan! 🚀',
            'data' => $feeder,
        ], 201);
    }


    public function update(Request $request, Feeder $manage)
    {
        $validatedData = $request->validate([
            'kode' => ['required', 'max:255', Rule::unique('feeders', 'kode')->ignore($manage->id)],
            'url' => 'required|url',
            'username' => 'required|string|max:255',
            'password' => 'nullable|string|min:6',
            'is_active' => 'nullable|boolean',
        ]);

        // Hapus password jika kosong. Mutator hanya akan dipanggil jika ada di $validatedData
        // if (!$request->filled('password')) {
        //     unset($validatedData['password']);
        // }

        $validatedData['is_active'] = $request->has('is_active');
        $manage->update($validatedData);

        return response()->json(['success' => true, 'message' => 'Feeder berhasil diperbarui!', 'data' => $manage->fresh()]);
    }


    public function destroy(Feeder $manage)
    {
        $manage->delete();

        return response()->json([
            'success' => true,
            'message' => 'Feeder berhasil dihapus.',
            'data' => [],
        ]);
    }
}
