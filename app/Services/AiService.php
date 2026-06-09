<?php

namespace App\Services;

class AiService
{
    public function generateCopy(array $productData)
    {
        // Estrutura pronta para integração OpenAI
        return [
            'titulo_curto' => 'Promoção ' . $productData['titulo'],
            'titulo_longo' => 'Super oferta para o produto ' . $productData['titulo'],
            'mensagem_telegram' => "🚨 ACHADO IMPERDÍVEL\n🔥 Produto altamente avaliado\n💰 De R$ {$productData['preco_original']} por R$ {$productData['preco_promocional']}\n⚠️ Oferta por tempo limitado\n👇 Confira agora\n" . $productData['link_afiliado'],
            'hashtags' => '#oferta #promocao #achado',
        ];
    }
}
