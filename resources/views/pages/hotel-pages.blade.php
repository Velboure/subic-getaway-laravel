
    @extends('layouts.public')

   @section('title', $hotel->name . ' | Subic Getaway')

    @section('content')

    <main>
        <section class="hero">
            <img src="{{ asset('images/hotel-featured.jpg') }}" alt="Subic Bay Venezia Hotel">
        </section>

        <div class="page-layout">

            <article class="main-content">

                <h1 class="page-title">{{ $hotel->name }}</h1>

                <img
                class="detail-hero"
                src="{{ $hotel->image ? asset('storage/' . $hotel->image) : asset('images/hotel-1.jpeg') }}"
                alt="{{ $hotel->name }}"
                >

                <div class="copy">
                    <p>{{ $hotel->description }}</p>
                </div>

                <h2 class="section-heading">Features and Amenities</h2>

                <div class="amenities">

                    @forelse ($hotel->features as $feature)

                        <section class="amenity">

                            @if ($feature->image)
                                <img
                                    src="{{ asset('storage/' . $feature->image) }}"
                                    alt="{{ $feature->name }}"
                                >
                            @endif

                            <h3>{{ $feature->name }}</h3>

                            <p>{{ $feature->description }}</p>

                        </section>

                    @empty

                        <p>No features and amenities available.</p>

                    @endforelse

                </div>

                <section class="rooms-section">

    <h2 class="section-heading">Rooms</h2>

    @forelse ($hotel->rooms as $room)

        <div class="room-item">

            <img
                src="{{ $room->image ? asset('storage/' . $room->image) : asset('images/standard.jpg') }}"
                alt="{{ $room->name }}"
            >

            <div class="room-details">

                <h3>{{ $room->name }} (₱{{ number_format($room->price, 2) }})</h3>

                    <p>{{ $room->description }}</p>

                        </div>

                    </div>

                    @empty

                        <p>No rooms available at the moment.</p>

                    @endforelse

                </section>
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

                            @foreach (\App\Models\Hotel::orderBy('name')->get() as $availableHotel)
                                <option value="{{ $availableHotel->id }}"
                                    {{ $hotel->id == $availableHotel->id ? 'selected' : '' }}>
                                    {{ $availableHotel->name }}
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
                    <img src="{{ asset('images/ads1.jpg') }}" alt="Hotel promotion">
                    <img src="{{ asset('images/ads2.jpeg') }}" alt="Travel promotion">
                </div>

            </aside>

        </div>
    </main>

    @endsection
