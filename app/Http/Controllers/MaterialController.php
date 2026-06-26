<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Material;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index(): JsonResponse
    {
        $materiales = Material::with('categoria')
            ->orderBy('descripcion')
            ->get();

        return response()->json([
            'data' => $materiales,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'codigo' => [
                'required',
                'integer',
                'unique:materiales,codigo',
            ],
            'unidad_medida' => [
                'required',
                'string',
                'max:100',
            ],
            'descripcion' => [
                'required',
                'string',
                'max:255',
            ],
            'ubicacion' => [
                'nullable',
                'string',
                'max:255',
            ],
            'categoria_id' => [
                'nullable',
                'exists:categorias,id',
            ],
            'categoria.nombre' => [
                'required_without:categoria_id',
                'string',
                'max:100',
            ],
        ]);

        $categoriaId = $datos['categoria_id'] ?? null;

        if ($categoriaId === null) {
            $categoria = Categoria::firstOrCreate([
                'nombre' => $request->input('categoria.nombre'),
            ]);

            $categoriaId = $categoria->id;
        }

        $material = Material::create([
            'codigo' => $datos['codigo'],
            'unidad_medida' => $datos['unidad_medida'],
            'descripcion' => $datos['descripcion'],
            'ubicacion' => $datos['ubicacion'] ?? null,
            'categoria_id' => $categoriaId,
        ]);

        return response()->json([
            'message' => 'Material creado correctamente.',
            'data' => $material->load('categoria'),
        ], 201);
    }

    public function update(Request $request, Material $material): JsonResponse
    {
        $datos = $request->validate([
            'codigo' => [
                'sometimes',
                'integer',
                Rule::unique('materiales', 'codigo')->ignore($material->id),
            ],
            'unidad_medida' => [
                'sometimes',
                'string',
                'max:100',
            ],
            'descripcion' => [
                'sometimes',
                'string',
                'max:255',
            ],
            'ubicacion' => [
                'nullable',
                'string',
                'max:255',
            ],
            'categoria_id' => [
                'nullable',
                'exists:categorias,id',
            ],
            'categoria.nombre' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        if ($request->filled('categoria.nombre')) {
            $categoria = Categoria::firstOrCreate([
                'nombre' => $request->input('categoria.nombre'),
            ]);

            $datos['categoria_id'] = $categoria->id;
        }

        unset($datos['categoria']);

        $material->update($datos);

        return response()->json([
            'message' => 'Material actualizado correctamente.',
            'data' => $material->fresh('categoria'),
        ]);
    }
}