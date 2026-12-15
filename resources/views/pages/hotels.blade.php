@extends('layouts.public')

@section('title', 'Hotels & Restaurant | Subic Getaway')

@section('content')

<main>
    <section class="hero">
        <img src="{{ asset('images/dining.jpeg') }}" alt="Restaurant interior">

        <button class="hero-arrow left" type="button" aria-label="Previous slide">‹</button>
        <button class="hero-arrow right" type="button" aria-label="Next slide">›</button>
    </section>

    <div class="page-layout">

        <section class="main-content">
            <h1 class="page-title">Hotels &amp; Restaurant</h1>

            <div class="content-list">

                @forelse ($hotels as $hotel)

                    <article class="content-item">

                        <div class="content-media">
                            <img
                                src="{{ $hotel->image ? asset('storage/' . $hotel->image) : asset('images/hotel-1.jpeg') }}"
                                alt="{{ $hotel->name }}"
                            >

                            <a class="read-more" href="{{ route('hotel.detail', $hotel->id) }}">
                                Read More
                            </a>
                        </div>

                        <div class="copy">
                            <h2>{{ $hotel->name }}</h2>
                            <p>{{ $hotel->location }}</p>
                            <p>{{ $hotel->description }}</p>
                        </div>

                    </article>

                @empty

                    <p>No hotels available at the moment.</p>

                @endforelse

            </div>
        </section>

        <aside> 

            <section class="booking-card" aria-labelledby="booking-title">
                <h2 id="booking-title">REQUEST BOOKING</h2>

                <form class="booking-form" action="{{ route('contact.booking') }}" method="POST">
                    
                    @csrf
                    <input type="hidden" value="{{ $hotel->id }}">
                    <label for="name">Your Name</label>
                    <input id="name" name="name" type="text" placeholder="Your Name">

                    <label for="hotel_id">Your Destination</label>
                    <select id="hotel_id" name="hotel_id" required>
                        <option value="">Select Hotel</option>

                        @foreach ($hotels as $hotel)
                            <option value="{{ $hotel->id }}">
                                {{ $hotel->name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="arrival">Date of Arrival</label>
                    <input id="arrival" name="arrival" type="date">

                    <label for="departure">Date of Departure</label>
                    <input id="departure" name="departure" type="date">

                    <label>Number of Persons:</label>

                    <div class="person-grid">
                        <input name="adults" type="number" min="0" placeholder="Adult">
                        <input name="children" type="number" min="0" placeholder="Children">
                    </div>

                    <label for="phone">Contact Number</label>
                    <input id="phone" name="phone" type="tel" placeholder="Contact Number">

                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" placeholder="Email Address">

                    <label for="activity">Preferred Activities</label>

                    <select id="activity" name="activity">
                        <option value="">Select activity</option>
                        <option>Beach</option>
                        <option>Dining</option>
                        <option>Adventure</option>
                        <option>Sightseeing</option>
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
