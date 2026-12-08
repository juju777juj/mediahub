<?php

// use Illuminate\Http\Request;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ContenuController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Routes publiques ( lecture )
// contenus
Route::get('/contenus', [ContenuController::class, 'index']);
Route::get('/contenus/{id}', [ContenuController::class, 'show']);

// auteurs
Route::get('/auteurs', [AuteurController::class, 'index']);
Route::get('/auteurs/{id}', [AuteurController::class, 'show']);

// commentaires
Route::get('/contenus/{id}/commentaires', [CommentaireController::class, 'index']);

// categories
Route::get('/categories', [CategorieController::class, 'index']);

// login
Route::post('/register', [AuthController::class, 'register'])-> middleware('throttle:register');
Route::post('/login', [AuthController::class, 'login'])-> middleware('throttle:login');

// test
Route::get('/contenus-recherche', [ContenuController::class,'rechercheVulnerable']);


// Routes protegees ( ecriture )
Route::middleware('auth:sanctum')->group(function () {
    // logout
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // contenus
    //même si la requète demande un contenu, l'envoi d'id de contenu fonctionne car le contrôleur va automatiquement chercher le contenu correspondant à l'id
    // Route::put('/contenus/{id}', [ContenuController::class, 'update']);
    // Route::delete('/contenus/{id}', [ContenuController::class, 'destroy']);
    Route::post('/contenus', [ContenuController::class, 'store']);
    Route::put('/contenus/{contenu}', [ContenuController::class, 'update'])->middleware('can:update,contenu');
    Route::delete('/contenus/{contenu}', [ContenuController::class, 'destroy'])->middleware('can:destroy,contenu');

    // auteurs
    Route::post('/auteurs', [AuteurController::class, 'store']);
    Route::put('/auteurs/{id}', [AuteurController::class, 'update']);
    Route::delete('/auteurs/{id}', [AuteurController::class, 'destroy']);
    
    // categories
    Route::post('/categories', [CategorieController::class, 'store']);

    // compte
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/me/password', [AuthController::class, 'mePassword']);
    Route::get('/me/tokens', [AuthController::class, 'meTokens']);
    Route::delete('/me/tokens/{id}', [AuthController::class, 'meTokenDelete']);
    Route::get('/me/notifications' , [AuthController::class,'mesNotifications']);
    Route::put('/me/notifications/{id}/read', [AuthController::class,'marquerNotificationLue']);

    // commentaires
    Route::post('/contenus/{id}/commentaires', [CommentaireController::class, 'store']);
    // Route::put('/contenus/{id}/commentaires/{commentaire}', [CommentaireController::class, 'update']->middleware('can:update,commentaire'));
    // Route::delete('/contenus/{id}/commentaires/{commentaire}', [CommentaireController::class, 'destroy']->middleware('can:destroy,commentaire'));
});
// SeKoaKEjOvuZML7IJ6ryqjYmX6n2RmgpaXhvJTtqc6577ae3