<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = ['cabang_id', 'kode', 'nama', 'stok', 'harga'];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }
}
