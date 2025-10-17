<?php

namespace App\Http\Controllers;

use App\Http\Data\ProfileData;
use App\Models\User; // Asegúrate de importar tu modelo User
use App\Models\UserUnit;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite; // Importa el facade de Socialite
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\Authenticated;
use Knuckles\Scribe\Attributes\Group;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;

#[Group("1.1. Authentication")]
class AuthController extends Controller
{
    #[DoNotDiscover]
    public function redirectTest(String $email): RedirectResponse
    {
        try {
            $user = User::where('email', $email)->first();
            $now = Carbon::now();
            $expirationTime = null;
            if ($now->hour < 5) {
                $expirationTime = $now->copy()->hour(5)->minute(0)->second(0);
            } else {
                $expirationTime = $now->copy()->addDay()->hour(5)->minute(0)->second(0);
            }
            $role = $user->roles->pluck('name')->first();
            $token = $user->createToken(
                'web_token',
                [$role],
                $expirationTime
            )->plainTextToken;
            $frontendRedirectUrl = env('FRONTEND_URL') . '/auth/callback?token=' . $token;
            return redirect()->away($frontendRedirectUrl);
        } catch (\Exception $e) {
            report($e); // Registra el error en los logs
            return redirect('/login')->with('error', 'Algo salió mal con la autenticación de Google.');
        }
    }

    #[DoNotDiscover]
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    #[DoNotDiscover]
    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $user = User::where('email', $googleUser->email)->first();
            $profilePictureUrl = $googleUser->avatar_original ?? $googleUser->avatar;
            if (empty($user->google_id)) {
                $user->google_id = $googleUser->id;
                $user->save();
            }
             if ($user->profile_picture_url !== $profilePictureUrl) {
                $user->profile_picture_url = $profilePictureUrl;
                $user->save();
            }
            $now = Carbon::now();
            $expirationTime = null;
            if ($now->hour < 5) {
                $expirationTime = $now->copy()->hour(5)->minute(0)->second(0);
            } else {
                $expirationTime = $now->copy()->addDay()->hour(5)->minute(0)->second(0);
            }
            $role = $user->roles->pluck('name')->first();
            $token = $user->createToken(
                'web_token',
                [$role],
                $expirationTime
            )->plainTextToken;
            $frontendRedirectUrl = env('FRONTEND_URL') . '/auth/callback?token=' . $token;
            return redirect()->away($frontendRedirectUrl);
        } catch (\Exception $e) {
            report($e); // Registra el error en los logs
            return redirect('/login')->with('error', 'Algo salió mal con la autenticación de Google.');
        }
    }

    #[Route(
        middleware: ['auth:sanctum'],
        fullUri: '/logout',
        method: 'post',
    )]
    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();
        return response()->noContent();
    }

    #[Route(
        middleware: ['auth:sanctum'],
        fullUri: '/profile',
        method: 'get',
    )]
    public function profile(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $role = $user->getRoleNames()->first();
        /** @var UserUnit|null $unit */
        $unit = UserUnit::with('unit')->firstWhere('user_id', $user->id);
        $profile = [
            "name" => $user->name,
            "email" => $user->email,
            "avatar_url" => $user->profile_picture_url ?? null,
            "role" => $role ?? null,
            "unit" => $unit->name ?? null,
        ];
        $profileData = ProfileData::from($profile);
        return response()->json($profileData);
    }
}
