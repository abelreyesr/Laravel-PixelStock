<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Plataforma;

class Producte extends Model
{
    use HasFactory;

    protected $table = 'productes';
    protected $fillable = ['sku', 'nom', 'plataforma', 'categoria_id', 'preu_venda', 'actiu'];

    protected function casts(): array
    {
        return ['plataforma' => Plataforma::class];
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
