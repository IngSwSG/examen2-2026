<?php

namespace Tests\Feature;

use App\Models\Material;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dadoUnMaterialQueNoExiste_insertarMaterial_funcionaCorrectamente(): void
    {
        $payload = [
            'codigo' => 1001,
            'unidad_medida' => 'unidad',
            'descripcion' => 'Alcohol en gel',
            'ubicacion' => 'Bodega principal',
            'categoria' => [
                'nombre' => 'Limpieza',
            ],
        ];

        $response = $this->postJson('/api/materiales', $payload);

        $response->assertCreated();

        $response->assertJsonFragment([
            'message' => 'Material creado correctamente.',
        ]);

        $response->assertJsonFragment([
            'codigo' => 1001,
            'descripcion' => 'Alcohol en gel',
            'unidad_medida' => 'unidad',
            'ubicacion' => 'Bodega principal',
        ]);

        $response->assertJsonFragment([
            'nombre' => 'Limpieza',
        ]);

        $this->assertDatabaseHas('categorias', [
            'nombre' => 'Limpieza',
        ]);

        $this->assertDatabaseHas('materiales', [
            'codigo' => 1001,
            'unidad_medida' => 'unidad',
            'descripcion' => 'Alcohol en gel',
            'ubicacion' => 'Bodega principal',
        ]);

        $this->assertEquals(1, Material::count());
    }
}