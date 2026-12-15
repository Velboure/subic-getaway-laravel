
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Subic Getaway</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <header class="admin-header">
        <h2>Subic Getaway Admin</h2>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </header>

    <main class="main-content">

        <h1>Admin Dashboard</h1>
        <p>Welcome, Administrator!</p>

        <h2 class="section-title">Management Modules</h2>

        <div class="module-grid">

            <a href="{{ route('admin.hotels.index') }}" class="module-card">
                <h3>Manage Hotels</h3>
                <p>Add, view, edit, and delete hotels.</p>
            </a>

            <a href="{{ route('admin.features.index') }}" class="module-card">
                <h3>Features & Amenities</h3>
                <p>Manage hotel features and amenities.</p>
            </a>

            <a href="{{ route('admin.rooms.index') }}" class="module-card">
                <h3>Manage Rooms</h3>
                <p>Manage room details and prices.</p>
            </a>

            <a href="{{ route('admin.bookings.index') }}" class="module-card">
                <h3>View Bookings</h3>
                <p>Review customer booking requests.</p>
            </a>

            <a href="{{ route('admin.messages.index') }}" class="module-card">
                <h3>View Messages</h3>
                <p>Read customer messages.</p>
            </a>

        </div>

    </main>

</body>
</html>
