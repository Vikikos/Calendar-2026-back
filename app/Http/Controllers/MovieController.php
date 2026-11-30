<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use App\Http\Resources\MovieResource;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::with('platforms')->latest()->take(24)->get();

        return response()->json([
            'status' => true,
            'data'   => MovieResource::collection($movies),
        ], 200);
    }

    public function show(Movie $movie)
    {
        $movie->load('platforms');

        return response()->json([
            'status' => true,
            'data'   => $movie
        ], 200);
    }

    public function toggleWatched(Request $request, Movie $movie)
    {
        $user = $request->user();

        // toggle() agrega la relación si no existe, o la elimina si ya existía
        $changes = $user->watchedMovies()->toggle($movie->id);

        $wasAttached = count($changes['attached']) > 0;

        return response()->json([
            'status'  => true,
            'message' => $wasAttached 
                ? 'Película marcada como vista' 
                : 'Película eliminada de vistas',
            'watched' => $wasAttached
        ], 200);
    }

    public function detailMovieUser(Request $request, Movie $movie)
    {
        // 1. Obtener el usuario autenticado desde Sanctum
        $user = $request->user();

        // 2. Cargar las plataformas asociadas a la película (con su URL pivote)
        $movie->load('platforms');

        // 3. Verificar si el ID de esta película existe en las películas vistas del usuario
        $isWatched = $user->watchedMovies()->where('movie_id', $movie->id)->exists();

        // 4. Transformar el modelo a array e inyectar el campo 'is_watched'
        $movieData = $movie->toArray();
        $movieData['is_watched'] = $isWatched;

        return response()->json([
            'status' => true,
            'data'   => $movieData
        ], 200);
    }

    public function calendarMovies(Request $request)
    {
        $user = $request->user();
        
        // 1. Obtener las plataformas del usuario
        $platforms = $user->platforms()->get();
        $totalPlatforms = $platforms->count();

        if ($totalPlatforms === 0) {
            return response()->json([
                'status'  => true,
                'count'   => 0,
                'message' => 'El usuario no tiene plataformas asignadas',
                'data'    => []
            ], 200);
        }

        $targetTotal = 24;
        $baseQuota = intdiv($targetTotal, $totalPlatforms);
        $remainder = $targetTotal % $totalPlatforms;

        // Calcular cuota fija por plataforma
        $quotas = [];
        foreach ($platforms as $index => $platform) {
            $extra = ($index < $remainder) ? 1 : 0;
            $quotas[$platform->id] = $baseQuota + $extra;
        }

        $selectedMovies = collect();
        $usedMovieIds = [];
        $unusedQuota = 0;

        // 2. Primera pasada: Obtener las películas MÁS RECIENTES (latest) según la cuota
        foreach ($platforms as $platform) {
            $quotaToFetch = $quotas[$platform->id];

            $movies = Movie::whereHas('platforms', function ($query) use ($platform) {
                $query->where('platforms.id', $platform->id);
            })
            ->whereNotIn('id', $usedMovieIds)
            ->latest() // <--- Orden fijo por fecha de creación (películas más recientes)
            ->take($quotaToFetch)
            ->get();

            if ($movies->count() < $quotaToFetch) {
                $unusedQuota += ($quotaToFetch - $movies->count());
            }

            foreach ($movies as $movie) {
                $usedMovieIds[] = $movie->id;
                $selectedMovies->push($movie);
            }
        }

        // 3. Segunda pasada (Relleno fijo): Si falta cuota, rellenar con las más recientes restantes
        if ($unusedQuota > 0 && $selectedMovies->count() < $targetTotal) {
            $platformIds = $platforms->pluck('id')->toArray();

            $extraMovies = Movie::whereHas('platforms', function ($query) use ($platformIds) {
                $query->whereIn('platforms.id', $platformIds);
            })
            ->whereNotIn('id', $usedMovieIds)
            ->latest() // <--- Mantiene el orden fijo determinista
            ->take($unusedQuota)
            ->get();

            foreach ($extraMovies as $movie) {
                $selectedMovies->push($movie);
            }
        }

        // 4. Cargar la relación con sus plataformas y el estado 'is_watched'
        $platformIds = $platforms->pluck('id')->toArray();
        $watchedMovieIds = $user->watchedMovies()->pluck('movies.id')->toArray();

        $result = $selectedMovies->map(function ($movie) use ($platformIds, $watchedMovieIds) {
            $movie->load(['platforms' => function ($query) use ($platformIds) {
                $query->whereIn('platforms.id', $platformIds);
            }]);

            $movieArray = $movie->toArray();
            $movieArray['is_watched'] = in_array($movie->id, $watchedMovieIds);

            return $movieArray;
        });

        return response()->json([
            'status'  => true,
            'count'   => $result->count(),
            'message' => 'Selección fija de las 24 películas más recientes por plataforma',
            'data'    => $result
        ], 200);
    }

    // public function userMovies(Request $request)
    // {
    //     // 1. Obtener el usuario autenticado
    //     $user = $request->user();

    //     // 2. Extraer los IDs de las plataformas que tiene asignadas el usuario
    //     $userPlatformIds = $user->platforms()->pluck('platforms.id');

    //     // 3. Consultar solo las películas que estén en al menos una de sus plataformas
    //     $movies = Movie::whereHas('platforms', function ($query) use ($userPlatformIds) {
    //         $query->whereIn('platforms.id', $userPlatformIds);
    //     })
    //     ->with(['platforms' => function ($query) use ($userPlatformIds) {
    //         // Opcional: Filtra las plataformas listadas en la respuesta a solo las del usuario
    //         $query->whereIn('platforms.id', $userPlatformIds);
    //     }])
    //     ->latest()
    //     ->get();

    //     return response()->json([
    //         'status'  => true,
    //         'count'   => $movies->count(),
    //         'message' => 'Películas disponibles para tus plataformas',
    //         'data'    => $movies
    //     ], 200);
    // }
}
