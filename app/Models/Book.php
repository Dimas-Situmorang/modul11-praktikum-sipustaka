<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok', 'cover_path'];

    protected $hidden = ['cover_path'];

    protected function casts(): array
    {
        return ['tahun_terbit' => 'integer', 'stok' => 'integer'];
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function toPublicArray(): array
    {
        return ['id' => $this->id, 'judul' => $this->judul, 'penulis' => $this->penulis,
            'penerbit' => $this->penerbit, 'tahun_terbit' => $this->tahun_terbit,
            'stok' => $this->stok, 'cover_url' => $this->cover_path ? url('/api/books/'.$this->id.'/cover') : null,
            'created_at' => $this->created_at, 'updated_at' => $this->updated_at];
    }
}
