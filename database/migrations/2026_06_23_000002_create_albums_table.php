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
        Schema::create('albums', function (Blueprint $table): void {
            $table->id();
            $table->string('titulo', 150);
            $table->unsignedSmallInteger('ano_lancamento')->nullable();

            /*
             * A chave estrangeira fica na tabela "albums", pois ela representa
             * o lado "muitos" do relacionamento: vários álbuns podem pertencer
             * a um único artista.
             */
            $table->foreignId('artista_id')
                ->constrained('artistas')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
