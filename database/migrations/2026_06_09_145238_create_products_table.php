<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('slug')->unique();
            $table->text('descricao')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('imagem_principal')->nullable();
            $table->json('galeria_imagens')->nullable();
            $table->decimal('preco_original', 10, 2)->nullable();
            $table->decimal('preco_promocional', 10, 2)->nullable();
            $table->decimal('desconto', 5, 2)->nullable();
            $table->decimal('avaliacao', 3, 2)->nullable();
            $table->integer('quantidade_vendas')->default(0);
            $table->integer('score')->default(0);
            $table->string('origem')->nullable();
            $table->string('link_original')->nullable();
            $table->string('link_afiliado')->nullable();
            $table->enum('status', ['Pendente', 'Aprovado', 'Rejeitado', 'Publicado', 'Arquivado'])->default('Pendente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
