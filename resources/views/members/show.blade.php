<x-layout>
    <h1>{{ $member["up"] }}</h1>

    @if($member["up"] != "2245047")
        <p>This isn't Kirra :[</p>
    @endif

    <p>this is {{ $member["name"]}}</p>
</x-layout>
