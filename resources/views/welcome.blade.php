<x-layout>
    <div class="banner">
        <p>Welcome to the Aviation Society!</p>
    </div>
    <section>
        <h3>Currently at X members</h3>
        <p>Thanks to everyone who's joined <3</p>
    </section>

    <section>
        <h3>Upcoming Events</h3>
        <div class='events'>
        @foreach($events as $event)
            <div class='item' >
                <div class="a"></div>
                <h5>{{ $event->title }}</h5>
                <p>{{ $event->description }}</p>
            </div>
        @endforeach
        </div>

        <h3>News</h3>
        <div class='news'>
        @foreach($news_items as $news)
            <div class='item'>
                <div class="a"></div>
                <h5>{{ $news->title }}</h5>
                <p>{{ $news->description }}</p>
            </div>
        @endforeach
        </div>
    </section>
</x-layout>
