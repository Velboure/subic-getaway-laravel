
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Room | Subic Getaway</title>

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
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        label {
            display: block;
            margin: 18px 0 7px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        button, a {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #198754;
            color: white;
            margin-top: 20px;
        }

        .back-btn {
            background: #6c757d;
            color: white;
            margin-top: 20px;
            margin-left: 8px;
        }

        .error-box {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 5px;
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

    <h1>Add New Room</h1>

    @if($errors->any())
        <div class="error-box">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.rooms.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label for="hotel_id">Select Hotel</label>
        <select name="hotel_id" id="hotel_id" required>
            <option value="">-- Select Hotel --</option>

            @foreach($hotels as $hotel)
                <option value="{{ $hotel->id }}"
                    {{ old('hotel_id') == $hotel->id ? 'selected' : '' }}>
                    {{ $hotel->name }}
                </option>
            @endforeach
        </select>

        <label for="name">Room Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="e.g. Deluxe Room"
            required
        >

        <label for="price">Price per Night (₱)</label>
        <input
            type="number"
            id="price"
            name="price"
            value="{{ old('price') }}"
            min="0"
            step="0.01"
            placeholder="e.g. 2500"
            required
        >

        <label for="description">Description (Optional)</label>
        <textarea
            id="description"
            name="description"
            placeholder="Enter room description..."
        >{{ old('description') }}</textarea>

        <label for="image">Room Image (Optional)</label>
        <input
            type="file"
            id="image"
            name="image"
            accept=".jpg,.jpeg,.png,.webp"
        >

        <small>Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 5MB.</small>

        <br>

        <button type="submit">Save Room</button>

        <a href="{{ route('admin.rooms.index') }}" class="back-btn">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
