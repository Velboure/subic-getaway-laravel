
@extends('layouts.public')

@section('title', 'Contact Us | Subic Getaway')

@section('content')

<main>
    <section class="hero">
        <img src="{{ asset('images/amenities.jpg') }}" alt="Subic Bay Venezia Hotel room">
        <button class="hero-arrow left" aria-label="Previous slide">‹</button>
        <button class="hero-arrow right" aria-label="Next slide">›</button>
    </section>

    <div class="page-layout">
        <section class="main-content">

            <h1 class="page-title">Contact Us</h1>
            <p>We would love to help you plan your Subic getaway.</p>

            @if(session('success'))
                <p style="color: green;">{{ session('success') }}</p>
            @endif

            @if(session('message_success'))
                <p style="color: green;">{{ session('message_success') }}</p>
            @endif

            @if($errors->any())
                <div style="color: red; margin-bottom: 15px;">
                    <strong>Please fix the following errors:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="booking-card" aria-labelledby="booking-title">
                <h2 id="booking-title">REQUEST BOOKING</h2>

                <form class="booking-form"
                      action="{{ route('contact.booking') }}"
                      method="POST">

                    @csrf

                    <label for="name">Your Name</label>
                    <input id="name" name="name" type="text"
                           value="{{ old('name') }}"
                           placeholder="Your Name" required>

                    <label for="hotel_id">Your Destination</label>
                    <select id="hotel_id" name="hotel_id" required>
                        <option value="">Select Hotel</option>

                        @foreach($hotels as $hotel)
                            <option value="{{ $hotel->id }}"
                                {{ old('hotel_id') == $hotel->id ? 'selected' : '' }}>
                                {{ $hotel->name }}
                            </option>
                        @endforeach
                    </select>

                    <label for="arrival">Date of Arrival</label>
                    <input id="arrival" name="arrival" type="date"
                           value="{{ old('arrival') }}" required>

                    <label for="departure">Date of Departure</label>
                    <input id="departure" name="departure" type="date"
                           value="{{ old('departure') }}" required>

                    <label>No of Persons:</label>
                    <div class="person-grid">
                        <input name="adults" type="number" min="0"
                               value="{{ old('adults', 1) }}"
                               placeholder="Adult" required>

                        <input name="children" type="number" min="0"
                               value="{{ old('children', 0) }}"
                               placeholder="Children" required>
                    </div>

                    <label for="phone">Contact Number</label>
                    <input id="phone" name="phone" type="tel"
                           value="{{ old('phone') }}"
                           placeholder="Contact Number">

                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email"
                           value="{{ old('email') }}"
                           placeholder="Email Address" required>

                    <label for="activity">Preferred Activities</label>
                    <select id="activity" name="activity">
                        <option value="">Select activity</option>
                        <option value="Beach" {{ old('activity') == 'Beach' ? 'selected' : '' }}>Beach</option>
                        <option value="Dining" {{ old('activity') == 'Dining' ? 'selected' : '' }}>Dining</option>
                        <option value="Adventure" {{ old('activity') == 'Adventure' ? 'selected' : '' }}>Adventure</option>
                        <option value="Sightseeing" {{ old('activity') == 'Sightseeing' ? 'selected' : '' }}>Sightseeing</option>
                    </select>

                    <button type="submit">Submit Booking Request</button>
                </form>
            </section>

            <section class="booking-card" aria-labelledby="message-title">
                <h2 id="message-title">SEND US A MESSAGE</h2>

                <form class="booking-form"
                      action="{{ route('contact.message') }}"
                      method="POST">

                    @csrf

                    <label for="message-name">Your Name</label>
                    <input id="message-name" name="name" type="text"
                           value="{{ old('name') }}"
                           placeholder="Your Name" required>

                    <label for="message-email">Email Address</label>
                    <input id="message-email" name="email" type="email"
                           value="{{ old('email') }}"
                           placeholder="Email Address" required>

                    <label for="subject">Subject</label>
                    <input id="subject" name="subject" type="text"
                           value="{{ old('subject') }}"
                           placeholder="Subject">

                    <label for="message">Your Message</label>
                    <textarea id="message" name="message"
                              placeholder="Write your message here..."
                              required>{{ old('message') }}</textarea>

                    <button type="submit">Send Message</button>
                </form>
            </section>

        </section>

        <aside>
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
