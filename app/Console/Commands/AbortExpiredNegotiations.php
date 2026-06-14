<?php

namespace App\Console\Commands;

use App\Models\ProjectMatch;
use App\Services\NegotiationService;
use Illuminate\Console\Command;


class AbortExpiredNegotiations extends Command
{
    //Nombre que el programador de tareas usa para llamar a este script
    protected $signature = 'negotiations:abort-expired';
    //Descripción del comando
    protected $description = 'Elimina los contratos con más de 24hrs en engociación y penaliza al squad.';
    /**
     * Se usa el archivo negotiationService para reutilizar el código
     */
    public function handle(NegotiationService $negotiationService)
    {
        $this->info('Procesando negociaciones expiradas...');

        // La bdd nos devuelve los que ya expiraron
        $expiredMatches = ProjectMatch::where('status', ProjectMatch::STATUS_IN_NEGOTIATION)
            ->where('negotiation_started_at', '<=', now()->subHours(24))
            ->get();

        if ($expiredMatches->isEmpty()) {
            $this->info('No se encontraron negociaciones expiradas en este momento.');
            return Command::SUCCESS;
        }

        $count = 0;
        foreach ($expiredMatches as $match) {
            // Reutilizamos la lógica del servicio
            $negotiationService->abortNegotiation($match);
            $count++;
            $this->line("Negociación finalizada: Match ID {$match->id} abortado. Squad ID {$match->squad_id} penalizado.");
        }

        // Lógica para imprimir los mensajes
        $verbo = $count === 1 ? 'cerró' : 'cerraron';
        $sustantivo = $count === 1 ? 'negociación vencida' : 'negociaciones vencidas';
        
        $this->info("Proceso completado con éxito. Se {$verbo} {$count} {$sustantivo}.");
        
        return Command::SUCCESS;
    }
    
}
