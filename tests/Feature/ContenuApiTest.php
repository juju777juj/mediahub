<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Contenu;

class ContenuApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_liste_des_contenus_est_accessible(): void
    {
        $reponse = $this->getJson('/api/contenus');
        $reponse->assertStatus(200);
    }

    public function test_un_contenu_existant_est_visible(): void
    {
        $contenu = Contenu::factory()->create([
            'titre' => 'Mon article de test',
        ]);
        $reponse = $this->getJson('/api/contenus/' . $contenu->id);
        $reponse->assertStatus(200);
        $reponse->assertJson([
            'data' => ['titre' => 'Mon article de test'],
        ]);
    }
}
