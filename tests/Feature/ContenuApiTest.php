<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ContenuApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_liste_des_contenus_est_accessible(): void
    {
        $reponse = $this->getJson('/api/contenus');
        $reponse->assertStatus(200);
    }
}
