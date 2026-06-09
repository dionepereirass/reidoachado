<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'titulo', 'slug', 'descricao', 'category_id', 'imagem_principal',
        'galeria_imagens', 'preco_original', 'preco_promocional', 'desconto',
        'avaliacao', 'quantidade_vendas', 'score', 'origem', 'link_original',
        'link_afiliado', 'status'
    ];
}
