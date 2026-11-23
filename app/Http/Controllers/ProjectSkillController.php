<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyProjectSkillRequest;
use App\Http\Requests\StoreProjectSkillRequest;
use App\Models\Project;
use App\Models\ProjectSkill;
use Illuminate\Http\JsonResponse;

class ProjectSkillController extends Controller
{
    /**
     * Lista las habilidades técnicas asociadas a un proyecto específico.
     */
    public function index(Project $project): JsonResponse
    {
        $skills = $project->skills()->orderBy('name')->get(['skills.id', 'skills.name', 'skills.slug']);

        return response()->json([
            'success' => true,
            'data'    => $skills,
        ]);
    }

    /**
     * Asocia una habilidad técnica a un proyecto evitando duplicados en project_skill.
     */
    public function store(StoreProjectSkillRequest $request, Project $project): JsonResponse
    {
        $projectSkill = ProjectSkill::firstOrCreate([
            'project_id' => $project->id,
            'skill_id'   => $request->validated('skill_id'),
        ]);

        return response()->json([
            'success' => true,
            'message' => __('messages.project_skills.attached'),
            'data'    => $projectSkill->load('skill:id,name,slug'),
        ], $projectSkill->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Elimina la asociación entre una habilidad técnica y un proyecto.
     */
    public function destroy(DestroyProjectSkillRequest $request, Project $project, int $skillId): JsonResponse
    {
        $deleted = ProjectSkill::where('project_id', $project->id)
            ->where('skill_id', $skillId)
            ->delete();

        if ($deleted === 0) {
            return response()->json([
                'success' => false,
                'message' => __('messages.project_skills.not_found'),
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => __('messages.project_skills.detached'),
        ]);
    }
}
