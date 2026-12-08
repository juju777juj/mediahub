<?php

namespace App\Jobs;

use App\Models\Contenu;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExporterContenusCsv implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public Contenu $contenus)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        
        
        /*$flux = fopen('php://temp','r+');
        fputcsv($flux, ['titre', 'categorie', 'auteur', 'nombre_commentaires']);
        foreach ($contenus as $contenu) {
            fputcsv($flux, [
                $contenu->titre,
                $contenu->categorie,
                $contenu->auteur->nom,
                $contenu->commentaires_count,
            ]);
        }
        rewind($flux);
        $contenuCsv = stream_get_contents($flux);
        fclose($flux);*/
    }
}
