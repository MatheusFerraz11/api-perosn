<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Permite usar factories para criar dados de teste.
    use HasFactory;

    /**
     * Define quais campos podem ser preenchidos em massa.
     * Isso serve para métodos como fill() e create().
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'quantity',
    ];

    /**
     * Define qual tabela do banco este model representa.
     */
    protected $table = 'products';
}
