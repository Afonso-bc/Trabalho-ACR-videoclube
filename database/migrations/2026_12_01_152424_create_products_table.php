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
            $table->string("Nome");
                $table->double("Duração");
                $table->double("Preço");
                $table->string("Descriçao");
                $table->string("Imagem");
                $table->string("Editora");
                $table->unsignedBigInteger("for_id");
            $table->timestamps();

        $table->foreign("for_id")->references("id")->on("formato");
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
