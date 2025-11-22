<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/members', function () {
    $members = [
        ['id' => 0, "name" => "kirra", "up" => "2245047"],
        ["id" => 1, "name" => "sam", "up" => "2222222"],
    ];
    return view('members.index', ['members' => $members]);
});

Route::get('/members/{id}', function ($id) {
    $members = [
        ['id' => 0, "name" => "kirra", "up" => "2245047"],
        ["id" => 1, "name" => "sam", "up" => "2222222"],
    ];
    return view('members.show', ['id' => $id, 'member' => $members[$id]]);
});

Route::get('/events', function () {
    return view('events.index');
});

Route::get('login', function () {
    return view('login.index');
});
