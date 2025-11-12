<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // Importante para usar Http::

class ApiController extends Controller
{
    /**
     * Muestra la lista de 12 Pokémon.
     */
    public function index()
    {
        // Usamos el cliente HTTP de Laravel
        $apirespond = Http::get('https://pokeapi.co/api/v2/pokemon?limit=12');
        $pokemons = $apirespond->json()['results'];

        // Apunta a la nueva vista 'pokemon.index' que crearemos
        return view('pokemon.index', compact('pokemons'));
    }

    /**
     * Muestra el detalle de un Pokémon específico.
     */
    public function show($nombre)
    {
        // Manejo de errores por si el Pokémon no existe
        try {
            $apirespond = Http::get("https://pokeapi.co/api/v2/pokemon/{$nombre}");

            if ($apirespond->failed()) {
                // Si la API devuelve 404, redirigimos de vuelta
                return redirect()->route('pokemon.index')->with('error', 'Pokémon no encontrado.');
            }

            $pokemon = $apirespond->json();
            return view('pokemon.show', compact('pokemon'));

        } catch (\Exception $e) {
            return redirect()->route('pokemon.index')->with('error', 'Error al conectar con la API.');
        }
    }

    public function rickAndMortyIndex()
    {
        try {
            // Obtenemos la primera página de personajes
            $apirespond = Http::get('https://rickandmortyapi.com/api/character');

            if ($apirespond->failed()) {
                return redirect()->route('dashboard')->with('error', 'Error al conectar con la API de Rick y Morty.');
            }

            $characters = $apirespond->json()['results'];
            return view('rickandmorty.index', compact('characters'));

        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Error al conectar con la API.');
        }
    }

    /**
     * Muestra el detalle de un personaje de Rick y Morty.
     */
    public function rickAndMortyShow($id)
    {
        try {
            $apirespond = Http::get("https://rickandmortyapi.com/api/character/{$id}");

            if ($apirespond->failed()) {
                return redirect()->route('rickandmorty.index')->with('error', 'Personaje no encontrado.');
            }

            $character = $apirespond->json();
            return view('rickandmorty.show', compact('character'));

        } catch (\Exception $e) {
            return redirect()->route('rickandmorty.index')->with('error', 'Error al conectar con la API.');
        }
    }
}