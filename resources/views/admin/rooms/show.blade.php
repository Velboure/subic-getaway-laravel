
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Details | Subic Getaway</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        .detail {
            margin: 20px 0;
        }

        .detail strong {
            display: block;
            margin-bottom: 7px;
        }

        .room-image {
            width: 100%;
            max-width: 400px;
            height: auto;
            border-radius: 8px;
        }

        .actions {
            margin-top: 25px;
        }

        a {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            margin-right: 8px;
        }

        .edit-btn {
            background: #198754;
        }

        .back-btn {
            background: #6c757d;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Room Details</h1>

    <div class="detail">
        <strong>Room ID</strong>
        {{ $room->id }}
    </div>

    <div class="detail">
        <strong>Hotel</strong>
        {{ $room->hotel->name ?? 'No hotel assigned' }}
    </div>

    <div class="detail">
        <strong>Room Name</strong>
        {{ $room->name }}
    </div>

    <div class="detail">
        <strong>Price per Night</strong>
        ₱{{ number_format($room->price, 2) }}
    </div>

    <div class="detail">
        <strong>Description</strong>
        {{ $room->description ?: 'No description available.' }}
    </div>

    <div class="detail">
        <strong>Image</strong>

        @if($room->image)
            <img
                src="{{ asset('storage/' . $room->image) }}"
                alt="{{ $room->name }}"
                class="room-image"
            >
        @else
            <p>No image uploaded.</p>
        @endif
    </div>

    <div class="detail">
        <strong>Date Created</strong>
        {{ $room->created_at->format('F d, Y h:i A') }}
    </div>

    <div class="detail">
        <strong>Last Updated</strong>
        {{ $room->updated_at->format('F d, Y h:i A') }}
    </div>

    <div class="actions">

        <a href="{{ route('admin.rooms.edit', $room->id) }}"
           class="edit-btn">Edit Room</a>

        <a href="{{ route('admin.rooms.index') }}"
           class="back-btn">Back to Rooms</a>

    </div>

</div>

</body>
</html>
