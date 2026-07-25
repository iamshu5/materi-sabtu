<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = ['nama', 'alamat', 'telepon'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}
