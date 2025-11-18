<!DOCTYPE html>
<html lang="es">
<head>
    <title>Para Ti </title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

   

    <!-- Personaje decorativo -->
    <img src="{{ asset('img/max.png') }}" class="side-character" alt="Max">

    <!-- Estrellitas si las usas -->
    <div class="stars"></div>

    <!-- Contenedor principal -->
    <div class="container">
        <h1>{{ $message }}</h1>

        <p class="subtext-romantic">
            Canciones que me recuerdan a ti y a nosotros.
        </p>

        <p>Gracias por existir.</p>

        <a class="btn" href="{{ route('songs.index') }}">
         Ver la Playlist 
 </a>
    </div>

    

</body>
</html>
