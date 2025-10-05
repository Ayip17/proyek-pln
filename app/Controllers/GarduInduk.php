<?php

namespace App\Controllers;

// Memberitahu bahwa kita akan menggunakan GiModel
use App\Models\GiModel;

class GarduInduk extends BaseController
{
    // Ini adalah fungsi yang akan dijalankan saat URL /garduinduk diakses
    public function index()
    {
        // 1. Membuat "objek" dari GiModel agar bisa kita pakai fungsinya
        $gi_model = new GiModel();

        // 2. Menyiapkan data untuk dikirim ke tampilan (View)
        $data = [
            'semua_gi' => $gi_model->findAll() // findAll() adalah perintah "ambil semua data dari tb_gi"
        ];

        // 3. Memuat file tampilan 'tampil_gi.php' dan mengirimkan data di atas ke dalamnya
        return view('tampil_gi', $data);
    }
}