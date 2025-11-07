<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    protected $table = 'pembelians';
    protected $primaryKey = 'id_pembelian';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama',
        'telepon',
        'status',
        'diskon',
    ];
}
