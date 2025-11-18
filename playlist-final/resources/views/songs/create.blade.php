<!DOCTYPE html>
<html lang="es">
<head>
    <title>Añadir Nueva Canción</title>
    <link rel="stylesheet" href="{{ asset('css/formulario.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
<body>
    <div class="form-container"> <h1><i class="fa-solid fa-circle-plus"></i></i> Añadir Nueva Canción</h1>

        @if ($errors->any())
            <div class="error-message">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('songs.store') }}">
            @csrf 
            
            <div>
                <label for="title">Título de la Canción:</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required>
            </div>
            
            <div>
                <label for="artist">Artista:</label>
                <input type="text" id="artist" name="artist" value="{{ old('artist') }}" required>
            </div>
            
            <div>
                <label for="url">Enlace (Spotify/YouTube):</label>
                <input type="url" id="url" name="url" value="{{ old('url') }}" required>
            </div>
            
            <div>
                <label for="notes">Tu Dedicatoria Personal:</label>
                <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
            </div>
            
            <button type="submit">Guardar Canción</button>
            <a href="{{ route('songs.index') }}">Cancelar</a>
        </form>
    </div>
</body>
</html>