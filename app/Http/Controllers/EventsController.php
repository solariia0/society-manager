<?php

namespace App\Http\Controllers;

use App\Models\Events;
use Illuminate\Http\Request;

class EventsController extends Controller
{
    public function index() {
        $events = Events::all();
        return view('events.index', ['events' => $events]);
    }

    public function show($title) {
        $event = Events::where('title', $title)->firstOrFail();
        return view('events.show', ['event' => $event]);
    }

    public function create() {

    }
}
