<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids; // Tambahkan ini

class MataKuliah extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'mata_kuliah';

    protected $fillable = [
        'nama_mk',
        'sks',
    ];

    // Karena pakai UUID (string), ubah konfigurasi ID
    public $incrementing = false;
    protected $keyType = 'string';
}
