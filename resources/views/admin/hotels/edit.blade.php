
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Hotel - Subic Getaway</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
        }

        h1 {
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-family: inherit;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        button, a {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            margin-top: 20px;
            font-size: 14px;
        }

        button {
            background: #e0a800;
            color: #222;
        }

        .back-btn {
            background: #555;
            color: white;
        }

        .hotel-image {
            display: block;
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 6px;
            margin-top: 10px;
        }

        .note {
            font-size: 13px;
            color: #777;
        }

        .error {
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

    <h1>Edit Hotel</h1>
    <p>Update the hotel information below.</p>

    @if($errors->any())
        <div class="error">
            <strong>Please fix the following errors:</strong>

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.hotels.update', $hotel->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label for="name">Hotel Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $hotel->name) }}"
            required
        >

        <label for="location">Location</label>
        <input
            type="text"
            id="location"
            name="location"
            value="{{ old('location', $hotel->location) }}"
            required
        >

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            required
        >{{ old('description', $hotel->description) }}</textarea>

        <label>Current Hotel Image</label>

        @if($hotel->image)
            <img
                src="{{ asset('storage/' . $hotel->image) }}"
                alt="{{ $hotel->name }}"
                class="hotel-image"
            >
        @else
            <p>No image uploaded.</p>
        @endif

        <label for="image">Replace Hotel Image (Optional)</label>
        <input
            type="file"
            id="image"
            name="image"
            accept="image/jpeg,image/png,image/webp"
        >

        <p class="note">
            Leave this empty to keep the current image.
            Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 2MB.
        </p>

        <label>Features & Amenities</label>

        @foreach (\App\Models\Feature::orderBy('name')->get() as $feature)

        <div style="margin: 10px 0;">

            <label style="display: inline; font-weight: normal;">

                <input
                    type="checkbox"
                    name="features[]"
                    value="{{ $feature->id }}"
                    style="width: auto;"
                    {{ $hotel->features->contains($feature->id) ? 'checked' : '' }}
                >

                {{ $feature->name }}

            </label>

        </div>

        @endforeach

        <button type="submit">Update Hotel</button>

        <a href="{{ route('admin.hotels.index') }}" class="back-btn">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
