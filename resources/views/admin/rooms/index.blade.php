
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management | Subic Getaway</title>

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

        .top-actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        a, button {
            display: inline-block;
            padding: 10px 14px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .add-btn {
            background: #198754;
            color: white;
        }

        .back-btn {
            background: #6c757d;
            color: white;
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

        .room-image {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }

        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .view-btn {
            background: #0d6efd;
            color: white;
        }

        .edit-btn {
            background: #ffc107;
            color: #222;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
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
                min-width: 750px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Room Management</h1>

    <div class="top-actions">
        <a href="{{ route('admin.rooms.create') }}" class="add-btn">
            + Add Room
        </a>

        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if($rooms->count() > 0)

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Room Name</th>
                    <th>Hotel</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($rooms as $room)
                    <tr>
                        <td>{{ $room->id }}</td>

                        <td>
                            @if($room->image)
                                <img
                                    src="{{ asset('storage/' . $room->image) }}"
                                    alt="{{ $room->name }}"
                                    class="room-image"
                                >
                            @else
                                No image
                            @endif
                        </td>

                        <td>{{ $room->name }}</td>

                        <td>{{ $room->hotel->name ?? 'No hotel assigned' }}</td>

                        <td>₱{{ number_format($room->price, 2) }}</td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('admin.rooms.show', $room->id) }}"
                                   class="view-btn">View</a>

                                <a href="{{ route('admin.rooms.edit', $room->id) }}"
                                   class="edit-btn">Edit</a>

                                <form action="{{ route('admin.rooms.destroy', $room->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this room?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else

        <div class="empty">
            <h3>No rooms found.</h3>
            <p>Click Add Room to create your first room.</p>
        </div>

    @endif

</div>

</body>
</html>
