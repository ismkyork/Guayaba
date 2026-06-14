<?php

namespace Database\Factories;

use App\Models\ProjectMatch;
use App\Models\Project;
use App\Models\Squad;
use Illuminate\Database\Eloquent\Factories\Factory;

// Generador de datos para siulaciones transaccionales
class ProjectMatchFactory extends Factory
{
    protected $model = ProjectMatch::class;
    /**
     * Define el estado inicial de una invitación
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        return [
            //Intenta unir el match a registros en la bdd, si la tabla está vacía crea los modelos
            'project_id' => Project::inRandomOrder()->first()->id ?? Project::factory(),
            'squad_id' => Squad::inRandomOrder()->first()->id ?? Squad::factory(),
            'is_interested' => 1,
            'status' => ProjectMatch::STATUS_PENDING,
            'client_accepted' => false,
            'squad_accepted' => false,
            'negotiation_started_at' => null,
        ];
    }
}
