<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Jobs\EnvoyerEmailBienvenue;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $donnees = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $donnees['name'],
            'email' => $donnees['email'],
            'password' => Hash::make($donnees['password']),
        ]);

        EnvoyerEmailBienvenue::dispatch($user);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json(['data' => $user, 'token' => $token], 201);
    }

    public function login(Request $request)
    {
        $donnees = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        $user = User::where('email', $donnees['email'])->first();
        if (! $user || ! Hash::check($donnees['password'], $user->password)) {
            return response()->json(['message' => 'Identifiants invalides.'], 401);
        }
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json(['data' => $user, 'token' => $token], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Deconnexion reussie.'], 200);
    }

    public function me(Request $request)
    {
        $data = [
            $request->user()->id,
            $request->user()->name,
            $request->user()->email,
        ];
        return response()->json(['data' => $data], 200);
    }

    public function mePassword(Request $request)
    {
        $donnees = $request->validate([
            'mot_de_passe_actuel' => 'required|string',
            'nouveau_mot_de_passe' => 'required|string|min:8',
        ]);

        // $user = User::where('email', $request->user()->email)->first();

        if (! Hash::check($donnees['mot_de_passe_actuel'], $request->user()->password)) {
            return response()->json(['message' => 'Mdp invalide.'], 422);
        } else {
            $request->user()->password = Hash::make($donnees['nouveau_mot_de_passe']);
            $request->user()->save();
        }
        return response()->json(['message' => "mot de passe changé"], 200);
    }

    public function meTokens(Request $request)
    {
        $data = [
            $request->user()->tokens,
        ];
        return response()->json(['data' => $data], 200);
    }

    public function meTokenDelete(Request $request, int $id)
    {
        if (!$request->user()->tokens()->where('id', $id)->first()) {
            return response()->json(['message' => "token introuvable"], 404);
        }
        $request->user()->tokens()->where('id', $id)->first()->delete();

        return response()->json(['message' => "token supprimé"], 200);
    }

    public function mesNotifications(Request $request)
    {
        return response()->json([
            'data' => $request->user()->notifications,
        ], 200);
    }

    public function marquerNotificationLue(Request $request, $id)
    {
        $notification = $request->user()->notifications()
            ->where(' id', $id)
            ->first();
        if (! $notification) {
            return response()->json(['message' => 'Notification introuvable.'], 404);
        }
        $notification->markAsRead();
        return response()->json(['message' => 'Notification marquee comme lue.'], 200);
    }
}
