<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    /**
     * Muestra una lista paginada de canciones.
     * También maneja el filtro para mostrar solo canciones favoritas.
     */
    public function index(Request $request)
    {
        // 1. Obtener el valor del filtro de la URL
        $filter = $request->get('filter');

        // 2. Iniciar la consulta de canciones
        $query = Song::query();
        
        // 3. Aplicar el filtro si es 'favorite'
        if ($filter === 'favorite') {
            $query->where('is_favorite', true);
        }

        // 4. PAGINACIÓN CLAVE: Obtener las canciones, mostrando 10 por página
        $songs = $query->orderBy('artist', 'asc')->paginate(10); 

        // 5. Devolver la vista con los datos
        return view('songs.index', [
            'songs' => $songs,
            'currentFilter' => $filter,
        ]);
    }

    /**
     * Muestra el formulario para crear una nueva canción.
     */
    public function create()
    {
        return view('songs.create');
    }

    /**
     * Almacena una nueva canción en la base de datos.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'artist' => 'required|max:255',
            'url' => 'nullable|url|max:255',
            'notes' => 'nullable|max:255',
            'is_favorite' => 'boolean',
        ]);

        // Aseguramos que is_favorite esté presente, incluso si el checkbox no se marcó
        $validated['is_favorite'] = $request->has('is_favorite');

        Song::create($validated);

        return redirect()->route('songs.index')->with('success', '¡Canción añadida con éxito!');
    }

    /**
     * Muestra el formulario para editar una canción existente.
     */
    public function edit(Song $song)
    {
        return view('songs.edit', ['song' => $song]);
    }

    /**
     * Actualiza la canción en la base de datos.
     */
    public function update(Request $request, Song $song)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'artist' => 'required|max:255',
            'url' => 'nullable|url|max:255',
            'notes' => 'nullable|max:255',
            'is_favorite' => 'boolean',
        ]);
        
        // Manejo del checkbox: si existe, es true; si no, es false.
        $validated['is_favorite'] = $request->has('is_favorite');

        $song->update($validated);

        return redirect()->route('songs.index')->with('success', '¡Canción actualizada con éxito!');
    }
    
    /**
     * Marca/Desmarca una canción como favorita.
     */
    public function favorite(Song $song)
    {
        $song->is_favorite = !$song->is_favorite;
        $song->save();

        return back();
    }

    /**
     * Elimina una canción de la base de datos.
     */
    public function destroy(Song $song)
    {
        $song->delete();

        return redirect()->route('songs.index')->with('success', 'Canción eliminada correctamente.');
    }
}