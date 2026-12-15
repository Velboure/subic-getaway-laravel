
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings Management | Subic Getaway</title>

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
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 14px;
            background: #6c757d;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f3f5;
        }

        .view-btn {
            display: inline-block;
            padding: 8px 12px;
            background: #0d6efd;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            background: #e9ecef;
            border-radius: 5px;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 25px;
        }

        @media (max-width: 700px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 15px;
                overflow-x: auto;
            }

            table {
                min-width: 800px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Bookings Management</h1>

    <a href="{{ route('admin.dashboard') }}" class="back-btn">
        Back to Dashboard
    </a>

    @if($bookings->count() > 0)

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Hotel</th>
                    <th>Room</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Guests</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>

                        <td>{{ $booking->customer_name }}</td>

                        <td>{{ $booking->hotel->name ?? 'N/A' }}</td>

                        <td>{{ $booking->room->name ?? 'N/A' }}</td>

                        <td>
                            {{ $booking->check_in ? $booking->check_in->format('M d, Y') : 'N/A' }}
                        </td>

                        <td>
                            {{ $booking->check_out ? $booking->check_out->format('M d, Y') : 'N/A' }}
                        </td>

                        <td>{{ $booking->guests }}</td>

                        <td>
                            <span class="status">
                                {{ ucfirst($booking->status ?? 'Pending') }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.bookings.show', $booking->id) }}"
                               class="view-btn">
                                View
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else

        <div class="empty">
            <h3>No bookings found.</h3>
            <p>Customer bookings will appear here.</p>
        </div>

    @endif

</div>

</body>
</html>
