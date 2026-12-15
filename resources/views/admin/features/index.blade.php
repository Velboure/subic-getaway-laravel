
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feature Management | Subic Getaway</title>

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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0;
        }

        a, button {
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 10px 14px;
            border-radius: 5px;
            color: white;
            font-size: 14px;
        }

        .add-btn {
            background: #198754;
        }

        .back-btn {
            background: #6c757d;
        }

        .view-btn {
            background: #0d6efd;
        }

        .edit-btn {
            background: #f0ad4e;
        }

        .delete-btn {
            background: #dc3545;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f3f5;
        }

        .hotel-image {
            width: 75px;
            height: 55px;
            object-fit: cover;
            border-radius: 5px;
        }

        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .error {
            background: #f8d7da;
            color: #842029;
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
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
        <h1>Feature & Amenities Management</h1>

        <a href="{{ route('admin.features.create') }}" class="add-btn">
            + Add Feature
        </a>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="back-btn">
        Back to Dashboard
    </a>

    <br><br>

    @if(session('success'))
        <div class="message success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="message error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="message error">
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
                    <th>Feature Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($features as $feature)
                    <tr>
                        <td>{{ $feature->id }}</td>

                        <td>
                            @if($feature->image)
                                <img
                                    src="{{ asset('storage/' . $feature->image) }}"
                                    class="hotel-image"
                                    alt="{{ $feature->name }}"
                                >
                            @else
                                No Image
                            @endif
                        </td>

                        <td>{{ $feature->name }}</td>

                        <td>{{ Str::limit($feature->description, 60) }}</td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('admin.features.show', $feature->id) }}"
                                   class="view-btn">
                                    View
                                </a>

                                <a href="{{ route('admin.features.edit', $feature->id) }}"
                                   class="edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('admin.features.destroy', $feature->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this feature?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            No features found. Click Add Feature to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
