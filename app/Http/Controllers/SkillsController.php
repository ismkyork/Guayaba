<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSkillRequest;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SkillsController extends Controller
{
    /**
     * Lista el catálogo de habilidades técnicas ordenadas alfabéticamente.
     */
    public function index(Request $request): JsonResponse
    {
        $skills = Skill::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = trim((string) $request->query('search'));
                $query->where('name', 'like', "%{$term}%");
            })
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return response()->json([
            'success' => true,
            'data'    => $skills,
        ]);
    }

    /**
     * Registra una nueva habilidad técnica si no existe previamente.
     */
    public function store(StoreSkillRequest $request): JsonResponse
    {
        $name = trim($request->validated('name'));

        $skill = Skill::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        );

        return response()->json([
            'success' => true,
            'message' => __('messages.skills.available'),
            'data'    => $skill,
        ], $skill->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Muestra el detalle de una habilidad específica.
     */
    public function show(Skill $skill): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $skill,
        ]);
    }
}
