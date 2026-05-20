<?php

use Illuminate\Support\Facades\Route;
use App\Models\Album;

Route::get('/', function () {
    return 'Laravel funcionando';
});

Route::get('/create-test-album', function () {

    Album::create([
        'nome' => 'Hybrid Theory',
        'artista' => 'Linkin Park',
        'ano_lancamento' => 2000,
        'url_imagem' => 'https://upload.wikimedia.org/wikipedia/en/2/2c/Linkin_Park_Hybrid_Theory_Album_Cover.jpg'
    ]);

    return 'Álbum criado com sucesso';
});

Route::get('/albums', function () {

    $albums = Album::all();

    return $albums;
});