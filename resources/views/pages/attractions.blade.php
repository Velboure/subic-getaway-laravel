
@extends('layouts.public')

@section('title', 'Attractions | Subic Getaway')

@section('content')

<main>

    <section class="hero">
        <img src="{{ asset('images/hero-attractions.jpg') }}" alt="Subic attraction">

        <button class="hero-arrow left" type="button" aria-label="Previous slide">‹</button>
        <button class="hero-arrow right" type="button" aria-label="Next slide">›</button>
    </section>

    <div class="page-layout">

        <section class="main-content">
            <h1 class="page-title">Attractions in Subic</h1>

            <div class="content-list">

                <article class="content-item">
                    <div class="content-media">
                        <img src="{{ asset('images/dolphin.jpeg') }}" alt="Marine wildlife attraction">
                        <a class="read-more" href="{{ url('/news') }}">Read More</a>
                    </div>

                    <div class="copy">
                        <h2>Ocean Adventure</h2>

                        <p>
                            Ocean Adventure is a marine-themed attraction in
                            Subic Bay where visitors can learn about marine
                            animals and discover the importance of ocean
                            conservation. It offers an educational experience
                            for families, students, and visitors interested
                            in marine life.
                        </p>

                        <p>
                            Visitors can explore marine exhibits and learn
                            more about the animals and their environment.
                            It is a great destination for a family day trip
                            filled with learning and discovery.
                        </p>
                    </div>
                </article>

                <article class="content-item">
                    <div class="content-media">
                        <img src="{{ asset('images/tiger.jpg') }}" alt="Tiger at a wildlife attraction">
                        <a class="read-more" href="{{ url('/news') }}">Read More</a>
                    </div>

                    <div class="copy">
                        <h2>Zoobic Safari</h2>

                        <p>
                            Zoobic Safari is a popular wildlife attraction
                            in Subic that gives visitors an opportunity to
                            discover different animals and learn about
                            wildlife. It is a fun destination for families
                            and animal lovers looking for an exciting
                            outdoor adventure.
                        </p>

                        <p>
                            Guests can explore designated areas, see
                            various wildlife species, and learn why
                            protecting animals and their habitats matters.
                            Remember to follow the park's safety rules
                            throughout your visit.
                        </p>
                    </div>
                </article>

                <article class="content-item">
                    <div class="content-media">
                        <img src="{{ asset('images/giraffe.jpeg') }}" alt="Giraffe at a wildlife attraction">
                        <a class="read-more" href="{{ url('/news') }}">Read More</a>
                    </div>

                    <div class="copy">
                        <h2>Wildlife Encounters</h2>

                        <p>
                            Get closer to the wonders of wildlife by
                            discovering animal attractions around Subic.
                            Seeing animals such as giraffes can be a
                            memorable experience for visitors who enjoy
                            nature, photography, and learning about
                            different species.
                        </p>

                        <p>
                            Make your trip more meaningful by learning
                            about animal conservation and responsible
                            tourism. Before visiting, check the attraction's
                            current animal exhibits, operating hours,
                            and admission fees.
                        </p>
                    </div>
                </article>

            </div>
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
