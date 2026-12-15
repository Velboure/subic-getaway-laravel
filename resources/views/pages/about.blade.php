
@extends('layouts.public')

@section('title', 'About Us | Subic Getaway')

@section('content')

<main>
    <section class="hero">
        <img src="{{ asset('images/resort.jpeg') }}" alt="Town and mountains">

        <button class="hero-arrow left" type="button" aria-label="Previous slide">
            ‹
        </button>

        <button class="hero-arrow right" type="button" aria-label="Next slide">
            ›
        </button>
    </section>

    <div class="page-layout">

        <article class="main-content">
            <h1 class="page-title">About Us</h1>

            <img
                class="featured-image"
                src="{{ asset('images/about-room.jpg') }}"
                alt="Comfortable room in Subic"
            >

            <div class="copy">
                <p>
                    Welcome to Subic Getaway, your guide to discovering relaxing
                    stays, exciting attractions, and memorable experiences in
                    Subic, Zambales. We aim to help travelers find places where
                    they can unwind, explore nature, enjoy local food, and spend
                    quality time with family and friends.
                </p>
            </div>

            <h2 class="section-heading">Brief History</h2>

            <div class="copy">
                <p>
                    Subic Getaway was created with a simple goal: to make discovering
                    places to visit in Subic easier and more enjoyable. Inspired by
                    the area's beaches, forests, recreational attractions, and
                    growing selection of places to stay, the website serves as a
                    helpful starting point for travelers planning their next trip.
                </p>
            </div>
        </article>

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
