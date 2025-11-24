<x-layout>
    <h1>Members page</h1>
    <p>Here you'll find all the members in your society</p>

   <ol>
   @foreach($members as $member)
       <li>
           <x-block href="/members/{{ $member['id'] }}">
               {{ $member['name'] }} | {{$member['up']}}
           </x-block>
       </li>
   @endforeach
   </ol>
</x-layout>
