<?php

namespace App\Models;

use CodeIgniter\Model;

class GiModel extends Model
{
    // Nama tabel di database yang akan diurus oleh model ini
    protected $table = 'tb_gi';
    
    // Nama Primary Key dari tabel tb_gi
    protected $primaryKey = 'id_location_gi';

    // Daftar kolom yang diizinkan untuk diisi/diubah nanti (penting untuk keamanan)
    protected $allowedFields = [
        'id_location_gi', 
        'nama_gi', 
        'description', 
        'nama_up3', 
        'ulp', 
        'status_kepemilikan', 
        'mode_opr', 
        'peredam'
    ];
}