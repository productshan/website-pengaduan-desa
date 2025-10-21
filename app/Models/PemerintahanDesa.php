<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemerintahanDesa extends Model
{
    use HasFactory;
    protected $fillable = ['nama', 'jabatan', 'gambar'];
}
