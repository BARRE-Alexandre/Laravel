<?php

use Illuminate\Support\Facades\Route;

Route::get('/game/{id}', function ($id) {
    return "Jeu n°{$id}";
}) -> whereNumber('id');

