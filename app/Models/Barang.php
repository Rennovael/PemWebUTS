<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barang extends Model
{
    protected $table = 'barang';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'kategori_id',
        'nama',
        'harga',
        'stok',
        'file_path',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}