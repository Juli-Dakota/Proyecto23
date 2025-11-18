<!DOCTYPE html>
<html lang="es">
<head>
    <title>Editar Canción</title>
    <link rel="stylesheet" href="{{ asset('css/formulario.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
<body>
    <div class="form-container">
       <h1 class="form-title">Editar Canción: "{{ $song->title }}" <i class="fa-solid fa-pencil"></i></h1>

        @if ($errors->any())
            <div style="color: #dc3545; background: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                <p>¡Ups! Hubo un problema con tu formulario:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('songs.update', $song->id) }}">
            @csrf
            @method('PUT') 
            
            <div class="form-group">
                <label for="title">Título de la Canción:</label>
                <input type="text" id="title" name="title" value="{{ old('title', $song->title) }}" required>
                @error('title') <p class="error-message">{{ $message }}</p> @enderror
            </div>
            
            <div class="form-group">
                <label for="artist">Artista:</label>
                <input type="text" id="artist" name="artist" value="{{ old('artist', $song->artist) }}" required>
                @error('artist') <p class="error-message">{{ $message }}</p> @enderror
            </div>
            
            <div class="form-group">
                <label for="url">Enlace (Spotify/YouTube):</label>
                <input type="url" id="url" name="url" value="{{ old('url', $song->url) }}" required>
                @error('url') <p class="error-message">{{ $message }}</p> @enderror
            </div>
            
            <div class="form-group">
                <label for="notes">Tu Dedicatoria Personal:</label>
                <textarea id="notes" name="notes">{{ old('notes', $song->notes) }}</textarea>
                @error('notes') <p class="error-message">{{ $message }}</p> @enderror
            </div>
            
            <button type="submit" class="btn-submit">Guardar Cambios</button>
            <a href="{{ route('songs.index') }}" class="btn-cancel">Cancelar</a>
        </form>
    </div>
</body>
</html>