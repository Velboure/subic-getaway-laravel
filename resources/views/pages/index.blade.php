
@extends('layouts.public')

@section('title', 'Home | Subic Getaway')

@section('content')

<main>
    <section class="hero" aria-label="Featured destination">
        <img src="{{ asset('images/cruiseship.jpg') }}" alt="Cruise ship at the Subic waterfront">

        <button class="hero-arrow left" type="button" aria-label="Previous slide">
            ‹
        </button>

        <button class="hero-arrow right" type="button" aria-label="Next slide">
            ›
        </button>
    </section>

    <div class="page-layout">

        <section class="main-content" aria-labelledby="home-title">
            <h1 id="home-title">Welcome to Subic Getaway</h1>

            <section class="content-list" aria-label="Featured articles">

                <article class="content-item">
                    <figure class="content-media">
                        <img src="{{ asset('images/island.jpeg') }}" alt="Beautiful coastal scenery in Subic">
                        <a class="read-more" href="{{ url('/hotels') }}">Read More</a>
                    </figure>

                    <div class="copy">
                        <h2>Must-See Places in Subic</h2>

                        <p>
                            Discover the beauty of Subic Bay, where visitors can enjoy scenic coastal views,
                            explore nature, and experience exciting outdoor activities.
                            From relaxing by the waterfront to visiting family-friendly attractions,
                            Subic offers something for every kind of traveler.
                        </p>

                        <p>
                            Nature lovers can explore the trails and wildlife attractions around the Subic Bay area,
                            while adventure seekers can enjoy forest excursions and other outdoor experiences.
                            Whether you are planning a weekend getaway or a family vacation, Subic is a destination worth exploring.
                        </p>
                    </div>
                </article>

                <article class="content-item">
                    <figure class="content-media">
                        <img src="{{ asset('images/Beef.jpeg') }}" alt="Restaurant dining table">
                        <a class="read-more" href="{{ url('/hotels') }}">Read More</a>
                    </figure>

                    <div class="copy">
                        <h2>Where to Eat When You’re in Subic</h2>

                        <p>
                            Subic is a great place to enjoy a variety of dining experiences,
                            from fresh seafood and Filipino comfort food to international dishes.
                            Visitors can find restaurants serving grilled seafood, sizzling meals, chicken dishes,
                            and local favorites perfect for lunch or dinner.
                        </p>

                        <p>
                            For a relaxing meal, consider dining near the waterfront,
                            where you can enjoy the coastal atmosphere with family and friends.
                            Whether you prefer a casual restaurant or a more comfortable dining experience,
                            there are plenty of food options to explore during your stay.
                        </p>
                    </div>
                </article>

            </section>

            <p>
                <a class="read-more-wide" href="{{ url('/news') }}">Read More Articles...</a>
            </p>

            <section class="testimonials" aria-labelledby="testimonial-title">
                <h2 id="testimonial-title">WHAT PEOPLE SAY ABOUT US</h2>

                <article class="testimonial">
                    <blockquote>
                        <p>"Subic is so beautiful and Subic Getaway has been so helpful."</p>
                    </blockquote>
                    <cite>Maritess Shen, 32, California</cite>
                </article>

                <article class="testimonial">
                    <blockquote>
                        <p>
                            "Subic Getaway removed all the stress of organizing our
                            vacation so that we could focus on just enjoying ourselves."
                        </p>
                    </blockquote>
                    <cite>Karen Smith, 22, New York</cite>
                </article>

                <p>
                    <a class="read-more-wide" href="{{ url('/contact') }}">
                        Read More Testimonials...
                    </a>
                </p>
            </section>
        </section>

        <aside aria-label="Booking and promotions">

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

            <section class="ads" aria-label="Promotional advertisements">
                <figure>
                    <img src="{{ asset('images/ads1.jpg') }}" alt="Luxury hotel promotion">
                </figure>

                <figure>
                    <img src="{{ asset('images/ads2.jpeg') }}" alt="Travel promotion">
                </figure>

                <figure>
                    <img src="{{ asset('images/ads3.jpeg') }}" alt="Travel promotion">
                </figure>
            </section>

        </aside>

    </div>
</main>

@endsection
