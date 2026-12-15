
@extends('layouts.public')

@section('title', 'News & Events | Subic Getaway')

@section('content')

<main>
    <section class="hero">
        <img src="{{ asset('images/hero.jpg') }}" alt="Destination view">
        <button class="hero-arrow left" aria-label="Previous slide">‹</button>
        <button class="hero-arrow right" aria-label="Next slide">›</button>
    </section>

    <div class="page-layout">
        <section class="main-content">
            <h1 class="page-title">News &amp; Events</h1>

            <article class="article-card">
                <img src="{{ asset('images/bedroom.jpeg') }}" alt="Comfortable hotel bedroom in Subic">
                <div>
                    <h2>Must-See Places in Subic</h2>
                    <p>
                        Subic is a great destination for travelers looking
                        for adventure, relaxation, and beautiful natural
                        scenery. From the beaches and forest trails to
                        family-friendly attractions, there are plenty of
                        places to explore during your visit.
                    </p>
                    <a class="read-more" href="{{ url('/attractions') }}">Read More</a>
                </div>
            </article>

            <article class="article-card">
                <img src="{{ asset('images/food.jpeg') }}" alt="Delicious food served at a restaurant">
                <div>
                    <h2>Where to Eat When You're in Subic</h2>
                    <p>
                        Discover the local food scene in Subic, where
                        visitors can enjoy Filipino favorites, freshly
                        prepared seafood, grilled dishes, and international
                        cuisine. Whether you're having lunch with family
                        or enjoying dinner with friends, there are dining
                        options for different tastes and budgets.
                    </p>
                    <a class="read-more" href="{{ url('/hotels') }}">Read More</a>
                </div>
            </article>

            <article class="article-card">
                <img src="{{ asset('images/page5_101.jpeg') }}" alt="Visitors enjoying a trip in Subic">
                <div>
                    <h2>Upcoming Events and Activities in Subic</h2>
                    <p>
                        Subic hosts a variety of recreational activities
                        and community events throughout the year. Depending
                        on the season, visitors may find sports activities,
                        local celebrations, outdoor adventures, and special
                        events around the Subic Bay area.
                    </p>
                    <p>
                        Planning a visit? Check official tourism pages and
                        event announcements for confirmed schedules, venues,
                        and registration details before traveling.
                    </p>
                    <a class="read-more" href="{{ url('/attractions') }}">Read More</a>
                </div>
            </article>
        </section>

        <aside>
            <section class="booking-card" aria-labelledby="booking-title">
                <h2 id="booking-title">REQUEST BOOKING</h2>

                <form class="booking-form" action="{{ route('contact.booking') }}" method="POST">

                    @csrf

                    <label for="name">Your Name</label>
                    <input id="name" name="name" type="text" placeholder="Your Name" required>

                    <label for="hotel_id">Your Destination</label>
                    <select id="hotel_id" name="hotel_id" required>
                        <option value="">Select Hotel</option>

                        @foreach (\App\Models\Hotel::orderBy('name')->get() as $hotel)
                            <option value="{{ $hotel->id }}">
                                {{ $hotel->name }}
                            </option>
                        @endforeach
                    </select>

                    <label for="arrival">Date of Arrival</label>
                    <input id="arrival" name="arrival" type="date" required>

                    <label for="departure">Date of Departure</label>
                    <input id="departure" name="departure" type="date" required>

                    <label>Number of Persons:</label>

                    <div class="person-grid">
                        <input name="adults" type="number" min="0" placeholder="Adult" required>
                        <input name="children" type="number" min="0" placeholder="Children" required>
                    </div>

                    <label for="phone">Contact Number</label>
                    <input id="phone" name="phone" type="tel" placeholder="Contact Number">

                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" placeholder="Email Address" required>

                    <label for="activity">Preferred Activities</label>

                    <select id="activity" name="activity">
                        <option value="">Select activity</option>
                        <option value="Beach">Beach</option>
                        <option value="Dining">Dining</option>
                        <option value="Adventure">Adventure</option>
                        <option value="Sightseeing">Sightseeing</option>
                    </select>

                    <button type="submit">Submit</button>

                </form>

            </section>

            <div class="ads" aria-label="Promotional advertisements">
                <img src="{{ asset('images/ads1.jpg') }}" alt="Luxury hotel promotion">
                <img src="{{ asset('images/ads2.jpeg') }}" alt="Travel promotion">
            </div>
        </aside>
    </div>
</main>

@endsection
