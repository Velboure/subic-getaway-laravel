
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details | Subic Getaway</title>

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
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        .detail {
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .detail strong {
            display: inline-block;
            width: 180px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 15px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 18px;
            }

            .detail strong {
                display: block;
                width: auto;
                margin-bottom: 6px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Booking Details</h1>

    <div class="detail">
        <strong>Booking ID:</strong>
        {{ $booking->id }}
    </div>

    <div class="detail">
        <strong>Customer Name:</strong>
        {{ $booking->customer_name }}
    </div>

    <div class="detail">
        <strong>Email:</strong>
        {{ $booking->email }}
    </div>

    <div class="detail">
        <strong>Phone:</strong>
        {{ $booking->phone ?? 'N/A' }}
    </div>

    <div class="detail">
        <strong>Hotel:</strong>
        {{ $booking->hotel->name ?? 'N/A' }}
    </div>

    <div class="detail">
        <strong>Room:</strong>
        {{ $booking->room->name ?? 'N/A' }}
    </div>

    <div class="detail">
        <strong>Check-in:</strong>
        {{ $booking->check_in ? $booking->check_in->format('F d, Y') : 'N/A' }}
    </div>

    <div class="detail">
        <strong>Check-out:</strong>
        {{ $booking->check_out ? $booking->check_out->format('F d, Y') : 'N/A' }}
    </div>

    <div class="detail">
        <strong>Guests:</strong>
        {{ $booking->guests }}
    </div>

    <div class="detail">
        <strong>Status:</strong>
        {{ ucfirst($booking->status ?? 'Pending') }}
    </div>

    <div class="detail">
        <strong>Special Requests:</strong>
        {{ $booking->special_requests ?? 'None' }}
    </div>

    <div class="detail">
        <strong>Date Created:</strong>
        {{ $booking->created_at->format('F d, Y h:i A') }}
    </div>

    <a href="{{ route('admin.bookings.index') }}" class="back-btn">
        Back to Bookings
    </a>

</div>

</body>
</html>
