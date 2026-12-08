<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreContenuRequest;
use App\Models\Contenu;
use App\Http\Resources\ContenuResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ContenuController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $categorie = $request->query('categorie');
        $requete = Contenu::with(['auteur', 'categories']);

        if ($categorie) {
            $requete->where('categorie', $categorie);
        }

        $colonnesTriables = ['titre', 'categorie', 'created_at'];
        $tri = in_array($request->query('tri'), $colonnesTriables)
            ? $request->query('tri')
            : 'titre';
        $ordre = $request->query('ordre') === 'desc' ? 'desc' : 'asc';

        $requete->orderBy($tri, $ordre);

        return ContenuResource::collection($requete->paginate(15));


        // return response()->json(['data' => $requete->get()], 200);

        /*$contenus = $categorie
            ? Contenu::where('categorie', $categorie)->get()
            : Contenu::all();
        return response()->json(['data' => $contenus], 200);*/
    }


    public function show($id)
    {
        $contenu = Contenu::with(['auteur', 'categories'])->find($id);

        if (!$contenu) {
            return response()->json(
                ['message' => 'Contenu introuvable .'],
                404
            );
        }
        // return response()->json(['data' => $contenu], 200);
        return new ContenuResource($contenu);
    }


    public function store(StoreContenuRequest $request)
    {
        $contenu = Contenu::create($request->validated());
        return response()->json(['data' => $contenu], 201);
    }


    public function update(StoreContenuRequest $request, Contenu $contenu)
    {
        //$contenu = Contenu::find($id);

        if (!$contenu) {
            return response()->json(
                ['message' => 'Contenu introuvable .'],
                404
            );
        }
        // $this->authorize('update', $contenu);

        $contenu->update($request->validated());

        return response()->json(['data' => $contenu], 200);
    }


    public function destroy(Contenu $contenu)
    {
        // $contenu = Contenu::find($id);
        if (!$contenu) {
            return response()->json(
                ['message' => 'Contenu introuvable .'],
                404
            );
        }

        // $this->authorize('destroy', $contenu);

        $contenu->delete();

        return response()->json(null, 204);
    }


    public function rechercheVulnerable(Request $request)
    {
        $q = $request->query('q');
        $resultats = Contenu::where('titre', 'like', "%$q%")->get();
        return response()->json(['data' => $resultats], 200);
    }


    /*private array $contenus = [
        ['id' => 1, 'titre' => 'Introduction au montage video', 'categorie' => 'video'],
        ['id' => 2, 'titre' => 'Recette de cuisine filmee', 'categorie' => 'video'],
        ['id' => 3, 'titre' => 'Portrait en noir et blanc', 'categorie' => ' image'],
        ['id' => 4, 'titre' => 'Interview d un artiste', 'categorie' => 'article'],
    ];*/


    /*public function index()
    {
        return response()->json(['data' => $this->contenus], 200);
    }*/

    /*public function show($id)
    {
        foreach ($this->contenus as $contenu) {
            if ($contenu['id'] == $id) {
                return response()->json(['data' => $contenu], 200);
            }
        }

        return response()->json(['message' => 'Contenu introuvable.'], 404);
    }


    public function index(Request $request)
    {
        $categorie = $request->query('categorie');
        if ($categorie) {
            $resultats = array_values(array_filter(
                $this->contenus,
                fn($contenu) => $contenu['categorie'] === $categorie
            ));
            return response()->json(['data' => $resultats], 200);
        }
        return response()->json(['data' => $this->contenus], 200);
    }*/

    // public function store(StoreContenuRequest $request)
    // {
    // /*$donneesValidees = $request->validate([
    // 'titre' => 'required|string|max:255',
    // 'categorie' => 'required|string',
    // 'description' => 'nullable|string',
    // ]);
    // $nouveauContenu = array_merge(['id' => 99], $donneesValidees);
    // return response()->json(['data' => $nouveauContenu], 201);*/
    // 
    // $donneesValidees = $request->validated();
    // $nouveauContenu = array_merge(['id' => 99], $donneesValidees);
    // return response()->json(['data' => $nouveauContenu], 201);
    // }
}
