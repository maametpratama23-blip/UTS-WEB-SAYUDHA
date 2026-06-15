<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    use HasFactory;

    // Kasih tau Laravel tabel apa yang dipakai
    protected $table = 'bahan_bakus';

    // Kasih tau kolom apa aja yang boleh diisi
    protected $fillable = ['nama_bahan', 'stok'];
}