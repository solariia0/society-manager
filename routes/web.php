<?php

use App\Http\Controllers\EventsController;
use App\Models\members;
use Illuminate\Support\Facades\Route;
use App\Models\News;
use App\Models\Events;

Route::get('/', function () {
    $news_items = News::all();
    $events = Events::all();

    return view('welcome', ['news_items' => $news_items, 'events' => $events]);
});

Route::get('/members', function () {
    $members = Members::all();
    return view('members.index', ['members' => $members]);
});

Route::get('/members/{id}', function ($id) {
    $members = [
        ['id' => 0, "name" => "kirra", "up" => "2245047"],
        ["id" => 1, "name" => "sam", "up" => "2222222"],
    ];
    return view('members.show', ['id' => $id, 'member' => $members[$id]]);
});

Route::get('/events', [EventsController::class, 'index']);

Route::get('/events/create', function () {
    return view('events.create');
});

Route::get('/events/{title}', [EventsController::class, 'show']);

Route::get('login', function () {
    return view('login.index');
});
