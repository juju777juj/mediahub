<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use App\Jobs\EnvoyerEmailBienvenue;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_inscription_reussie(): void
    {
        $reponse = $this->postJson('/api/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@mediahub.fr',
            'password' => 'motdepasse123',
        ]);
        $reponse->assertStatus(201);
        $reponse->assertJsonStructure(['data', 'token']);
    }

    public function test_inscription_echoue_sans_email(): void
    {
        $reponse = $this->postJson('/api/register', [
            'name' => 'Ada Lovelace',
            'password' => 'motdepasse123',
        ]);
        $reponse->assertStatus(422);
    }

    public function test_connexion_reussie(): void
    {
        User::factory()->create([
            'email' => 'ada@mediahub.fr',
            'password' => Hash::make('motdepasse123'),
        ]);
        $reponse = $this->postJson('/api/login', [
            'email' => 'ada@mediahub.fr',
            'password' => 'motdepasse123',
        ]);
        $reponse->assertStatus(200);
    }

    public function test_connexion_echoue_mauvais_mot_de_passe(): void
    {
        User::factory()->create([
            'email' => 'ada@mediahub.fr',
            'password' => Hash::make('motdepasse123'),
        ]);
        $reponse = $this->postJson('/api/login', [
            'email' => 'ada@mediahub.fr',
            'password' => 'mauvais',
        ]);
        $reponse->assertStatus(401);
    }

    public function test_l_inscription_declenche_l_email_de_bienvenue(): void
    {
        Queue::fake();
        $this->postJson('/api/register', [
            'name' => 'Ada',
            'email' => 'ada2@mediahub.fr',
            'password' => 'motdepasse123',
        ]);
        Queue::assertPushed(EnvoyerEmailBienvenue::class);
    }
}
