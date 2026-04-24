<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    //inisialisasi tabel
    protected $table = 'buku';
    
    //inisialisasi primary key
    protected $primaryKey = 'id';

    //kolom data yang bisa diisi
    //protected $fillable = ['judul', 'penulis', 'tahun_terbit'];

    //kolom data yang tidak boleh diisi
    protected $guarded = ['id'];
}
