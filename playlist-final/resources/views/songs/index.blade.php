<!DOCTYPE html>
<html lang="es">
<head>
    <title>Nuestra Playlist</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="page-container">

<h1 class="table-title"><i class="fa-solid fa-radio"></i> Nuestra Playlist Especial</h1>

        <div class="filter-controls">
            <span class="filter-label">Filtrar:</span>
            
            <a href="{{ route('songs.index') }}" 
                class="filter-btn {{ $currentFilter === 'all' ? 'active' : '' }}">
                Todas las Canciones
            </a>
            
            <a href="{{ route('songs.index', ['filter' => 'favorite']) }}" 
                class="filter-btn {{ $currentFilter === 'favorite' ? 'active' : '' }}">
                Solo Favoritas <i class="fa-solid fa-heart" style="color: red;"></i>
            </a>
        </div>
        <a href="{{ route('songs.create') }}" class="add-link">
            <i class="fa-solid fa-plus"></i> Añadir Nueva Canción
        </a>

        @if (session('success'))
            <div class="session-success-message">
                {{ session('success') }}
            </div>
        @endif

        @if (count($songs) === 0)
            <p style="font-size: 1.1em; color: #888;">Aún no has añadido ninguna canción. ¡Es hora de crear la playlist!</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Artista</th>
                        <th>Dedicatoria Personal</th>
                        <th>Enlace</th>
                        <th>Favorita</th> 
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
    @foreach ($songs as $song)
        <tr>
            <td data-label="TÍTULO">{{ $song->title }}</td>
            
            <td data-label="ARTISTA">{{ $song->artist }}</td>
            
            <td data-label="DEDICATORIA PERSONAL">{{ $song->notes }}</td>
            
            <td data-label="ENLACE" class="url-column">
                @if ($song->url)
                    <a href="{{ $song->url }}" target="_blank" class="action-link" title="Abrir Canción">
                        <i class="fa-solid fa-external-link-alt"></i> Enlace
                    </a>
                @else
                    N/A
                @endif
            </td>
            
            <td data-label="FAVORITA" class="favorite-column">
                <form action="{{ route('songs.favorite', $song) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="favorite-btn" title="Marcar como favorito">
                        @if ($song->is_favorite)
                            <i class="fa-solid fa-heart" style="color: #FF0077;"></i> 
                        @else
                            <i class="fa-regular fa-heart"></i>
                        @endif
                    </button>
                </form>
            </td>
            
            <td data-label="ACCIONES" class="actions-column">
                <a href="{{ route('songs.edit', $song) }}" class="action-link" title="Editar">
                    <i class="fa-solid fa-pencil"></i>
                </a>
                
                <form action="{{ route('songs.destroy', $song) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn" onclick="return confirm('¿Estás seguro de que quieres eliminar esta canción?');" title="Eliminar">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>
            </table>

     <!-- LINEA DE CDGO ENCARGADA DE LA PAGINACION -->      
<div class="pagination-container">
    {{ $songs->links('pagination::simple-default') }}
</div>



        @endif
        
        <hr class="separator">
        <a href="/" class="back-link-bottom">← Volver</a>

    </div>

</body>
</html>