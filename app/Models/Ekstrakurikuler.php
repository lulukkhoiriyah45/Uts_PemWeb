<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model {
    protected $fillable = ['nama_siswa', 'kelas', 'pilihan_ekskul', 'hari_latihan', 'status_keaktifan'];
}