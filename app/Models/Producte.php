<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\Plataforma;

class Producte extends Model
{
    protected $table = 'productes';
    protected $fillable = ['sku', 'nom', 'plataforma', "preu_venda"];
    protected function casts(): array
    {
        return ['plataforma' => Plataforma::class];
    }
}
