<?php

namespace App\Services;

use App\Repositories\ProductRepository;

class ProductService
{
    protected $repository;

    public function __construct(ProductRepository $repository)
    {
        $this->repository = $repository;
    }

    public function calculateScore(array $data)
    {
        $score = 0;

        // Exemplo simplificado do sistema de Score (0 a 100)
        // Desconto
        if (isset($data['desconto']) && $data['desconto'] > 0) {
            $score += min($data['desconto'] * 0.5, 30);
        }

        // Avaliação (0 a 5)
        if (isset($data['avaliacao']) && $data['avaliacao'] > 0) {
            $score += ($data['avaliacao'] / 5) * 40;
        }

        // Quantidade vendida
        if (isset($data['quantidade_vendas']) && $data['quantidade_vendas'] > 100) {
            $score += 20;
        }

        // Popularidade/Frete etc
        $score += 10;

        return min(round($score), 100);
    }
}
