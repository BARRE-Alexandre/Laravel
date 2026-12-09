<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $games = [
        1 => [
             'title'        => 'Elden Ring',
            'synopsis'     => 'Un action-RPG en monde ouvert...',
            'release_year' => 2022,
            'rating'       => 4.8,
            'category'     => 'RPG',
            'platforms'    => ['PC', 'PS5', 'Xbox Series'],
            'cover_url'    => 'https://via.assets.so/game.png?id=1&q=95&w=300&h=450&fit=cover',
            ],
        2 => [
        
            ],
    ];
    return view('welcome');
});

Route::get('/game/{id}', function ($id) {
    return "Jeu n°{$id}";
}) ->whereNumber('id') ->name('games.show');

