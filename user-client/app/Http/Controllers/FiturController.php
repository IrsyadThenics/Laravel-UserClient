<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;

class FiturController extends Controller
{
    public function index()
    {
        // 1. Ambil data dari API Backend (Port 8080)
        // Gunakan URL yang sudah terbukti jalan di Postman Anda
        $response = Http::acceptJson()->get('http://127.0.0.1:8080/api/fitur');

        if ($response->successful()) {
            // 2. Ambil bagian "data" dari JSON hasil Postman
            $fitur = $response->json()['data'] ?? []; 

            // 3. Kirim ke view 'DataFitur'
            return view('DataFitur', compact('fitur'));
        }

        // Jika gagal konek ke port 8080
        return abort(500, 'Gagal terhubung ke API Backend di Port 8080');
    }

    public function show($id)
    {
        $response = Http::acceptJson()->get("http://127.0.0.1:8080/api/fitur/{$id}");

        if ($response->successful()) {
            $item = $response->json()['data'] ?? null;
            return view('DataFiturDetail', compact('item'));
        }

        return abort(404, 'Fitur tidak ditemukan');
    }
}