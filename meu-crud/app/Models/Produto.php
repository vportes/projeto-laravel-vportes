<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Produto extends Model
{
    use HasFactory;


    protected $fillable = [
        'nome',
        'descricao',
        'preco',
        'data_lancamento',
        'ativo',
        'image_path',
    ];


    protected $casts = [
        'data_lancamento' => 'date',
        'ativo' => 'boolean',
        'preco' => 'decimal:2',
    ];
}
