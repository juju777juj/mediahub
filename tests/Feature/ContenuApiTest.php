<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Contenu;
use App\Models\User;
use App\Models\Auteur;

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

    public function test_creer_contenu_sans_authentification(): void
    {
        $reponse = $this->postJson('/api/contenus', [
            'titre' => 'X',
            'categorie' => 'video',
        ]);
        $reponse->assertStatus(401);
    }

    public function test_creer_contenu_authentifie(): void
    {
        $user = User::factory()->create();
        $auteur = Auteur::factory()->create([
            'user_id' => $user->id
        ]);
        $reponse = $this->actingAs($user)->postJson('/api/contenus', [
            'titre' => 'Mon article',
            'categorie' => 'video',
            'auteur_id' => (string) $user->id
        ]);
        $reponse->assertStatus(201);
    }

    public function test_un_autre_utilisateur_ne_peut_pas_modifier(): void
    {
        $proprietaire = User::factory()->create();
        $auteur = Auteur::factory()->create([
            'user_id' => $proprietaire->id
        ]);
        $contenu = Contenu::factory()->create(['auteur_id' => $auteur->id]);
        $intrus = User::factory()->create();
        $reponse = $this->actingAs($intrus)
            ->putJson('/api/contenus/' . $contenu->id, ['titre' => 'Piratage', 'categorie' => 'Piratage']);
        $reponse->assertStatus(403);
    }

    public function test_le_proprietaire_peut_modifier_son_contenu(): void
    {
        $proprietaire = User::factory()->create();
        $auteur = Auteur::factory()->create([
            'user_id' => $proprietaire->id
        ]);
        $contenu = Contenu::factory()->create(['auteur_id' => $auteur->id]);
        $reponse = $this->actingAs($proprietaire)
            ->putJson('/api/contenus/' . $contenu->id, ['titre' => 'normalement c bon', 'categorie' => 'normalement c bon']);
        $reponse->assertStatus(200);
    }
}
