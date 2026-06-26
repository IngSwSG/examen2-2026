<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        Schema::create('materiales', function (Blueprint $table) {
            $table->id();
            $table->integer('codigo')->unique();
            $table->string('unidad_medida');
            $table->string('descripcion');
            $table->string('ubicacion')->nullable();

            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->timestamps();
        });

        Schema::create('unidades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        Schema::create('presupuestos', function (Blueprint $table) {
            $table->id();
            $table->integer('codigo_presupuesto')->unique();
            $table->string('nombre_presupuesto');

            $table->foreignId('unidad_id')
                ->nullable()
                ->constrained('unidades')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->timestamps();
        });

        Schema::create('material_unidades', function (Blueprint $table) {
            $table->id();
            $table->integer('cantidad')->default(0);

            $table->foreignId('material_id')
                ->constrained('materiales')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('unidad_id')
                ->constrained('unidades')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('presupuesto_id')
                ->nullable()
                ->constrained('presupuestos')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->timestamps();
        });

        Schema::create('requisiciones', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha');
            $table->string('estado');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requisiciones');
        Schema::dropIfExists('material_unidades');
        Schema::dropIfExists('presupuestos');
        Schema::dropIfExists('unidades');
        Schema::dropIfExists('materiales');
        Schema::dropIfExists('categorias');
    }
};