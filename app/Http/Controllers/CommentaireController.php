<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreCommentaireRequest;
use App\Http\Resources\CommentaireResource;
use App\Notifications\NouveauCommentaire;
use App\Jobs\NotifierNouveauCommentaire;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use App\Models\Commentaire;
use App\Models\Contenu;

class CommentaireController extends Controller
{
    use AuthorizesRequests;

    public function index($id)
    {
        $contenu = Contenu::find($id);
        if (!$contenu) {
            return response()->json(['message' => "contenu introuvable"], 404);
        }

        $commentaires = Commentaire::where("contenu_id", $id);

        // return response()->json(['data' => $commentaires], 200);
        return CommentaireResource::collection($commentaires->paginate(10));
    }

    public function store(StoreCommentaireRequest $request, int $id)
    {
        $contenu = Contenu::find($id);

        if (!$contenu) {
            return response()->json(['message' => 'Contenu introuvable.'], 404);
        }

        $donnees = $request->validate([
            'texte' => 'required|string|max:1023',
        ]);

        $commentaire = new Commentaire();
        $commentaire->texte = $donnees['texte'];
        $commentaire->contenu_id = $contenu->id;
        $commentaire->user_id = $request->user()->id;
        $commentaire->nom_auteur = $request->user()->name;
        $commentaire->save();

        // NotifierNouveauCommentaire::dispatch($commentaire);
        $utilisateurAuteur = $commentaire->contenu->auteur->user;
        if ($utilisateurAuteur) {
            $utilisateurAuteur->notify(new NouveauCommentaire($commentaire));
        }

        return response()->json(['data' => $commentaire], 201);
    }


    public function update(StoreCommentaireRequest $request, $id)
    {
        $commentaire = Commentaire::find($id);

        if (!$commentaire) {
            return response()->json(
                ['message' => 'Commentaire introuvable .'],
                404
            );
        }
        // $this->authorize('update', $commentaire);

        $commentaire->update($request->validated());

        return response()->json(['data' => $commentaire], 200);
    }


    public function destroy($id)
    {
        $commentaire = Commentaire::find($id);
        if (!$commentaire) {
            return response()->json(
                ['message' => 'Commentaire introuvable .'],
                404
            );
        }

        // $this->authorize('destroy', $commentaire);

        $commentaire->delete();

        return response()->json(null, 204);
    }
}
