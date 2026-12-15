
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hotels - Subic Getaway</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
            background: #f4f6f9;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        h1 {
            margin-top: 0;
        }

        a, button {
            text-decoration: none;
            padding: 9px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .add-btn {
            background: #198754;
            color: white;
        }

        .back-btn {
            background: #555;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

        .hotel-image {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }

        .action-btn {
            display: inline-block;
            margin: 2px;
            color: white;
        }

        .view-btn {
            background: #0d6efd;
        }

        .edit-btn {
            background: #e0a800;
        }

        .delete-btn {
            background: #dc3545;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Hotel Management</h1>

        <div>
            <a href="{{ route('admin.dashboard') }}" class="back-btn">
                Back to Dashboard
            </a>

            <a href="{{ route('admin.hotels.create') }}" class="add-btn">
                + Add Hotel
            </a>
        </div>
    </div>

    <p>Manage all hotels in Subic Getaway.</p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Hotel Name</th>
                    <th>Location</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($hotels as $hotel)
                    <tr>
                        <td>{{ $hotel->id }}</td>

                        <td>
                            @if($hotel->image)
                                <img
                                    src="{{ asset('storage/' . $hotel->image) }}"
                                    alt="{{ $hotel->name }}"
                                    class="hotel-image"
                                >
                            @else
                                No Image
                            @endif
                        </td>

                        <td>{{ $hotel->name }}</td>

                        <td>{{ $hotel->location }}</td>

                        <td>
                            <a href="{{ route('admin.hotels.show', $hotel->id) }}"
                               class="action-btn view-btn">
                                View
                            </a>

                            <a href="{{ route('admin.hotels.edit', $hotel->id) }}"
                               class="action-btn edit-btn">
                                Edit
                            </a>

                            <form action="{{ route('admin.hotels.destroy', $hotel->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Are you sure you want to delete this hotel?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            No hotels found. Click Add Hotel to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
