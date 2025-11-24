<x-layout>
    <h1>EVENTS</h1>

    @foreach($events as $event)
        <h1>{{ $event->title }}</h1>
        <h3>{{ $event->description }}</h3>
    @endforeach
</x-layout>
