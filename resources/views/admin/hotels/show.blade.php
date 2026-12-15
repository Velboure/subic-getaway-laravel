
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Details - Subic Getaway</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
        }

        h1 {
            margin-top: 0;
        }

        .hotel-image {
            width: 100%;
            max-height: 350px;
            object-fit: cover;
            border-radius: 8px;
            margin: 15px 0;
        }

        .details {
            margin-top: 20px;
        }

        .details p {
            line-height: 1.6;
        }

        .label {
            font-weight: bold;
        }

        a {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
            margin-right: 8px;
        }

        .back-btn {
            background: #555;
            color: white;
        }

        .edit-btn {
            background: #e0a800;
            color: #222;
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

    <h1>Hotel Details</h1>

    @if($hotel->image)
        <img
            src="{{ asset('storage/' . $hotel->image) }}"
            alt="{{ $hotel->name }}"
            class="hotel-image"
        >
    @else
        <p>No hotel image available.</p>
    @endif

    <div class="details">

        <p>
            <span class="label">Hotel ID:</span>
            {{ $hotel->id }}
        </p>

        <p>
            <span class="label">Hotel Name:</span>
            {{ $hotel->name }}
        </p>

        <p>
            <span class="label">Location:</span>
            {{ $hotel->location }}
        </p>

        <p>
            <span class="label">Description:</span>
            {{ $hotel->description }}
        </p>

        <p>
            <span class="label">Date Created:</span>
            {{ $hotel->created_at->format('F d, Y') }}
        </p>

        <p>
            <span class="label">Last Updated:</span>
            {{ $hotel->updated_at->format('F d, Y') }}
        </p>

    </div>

    <a href="{{ route('admin.hotels.index') }}" class="back-btn">
        Back to Hotels
    </a>

    <a href="{{ route('admin.hotels.edit', $hotel->id) }}" class="edit-btn">
        Edit Hotel
    </a>

</div>

</body>
</html>
