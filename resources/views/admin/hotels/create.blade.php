
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Hotel - Subic Getaway</title>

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
            background: #198754;
            color: white;
        }

        .back-btn {
            background: #555;
            color: white;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 5px;
        }

        .note {
            font-size: 13px;
            color: #777;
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

    <h1>Add New Hotel</h1>
    <p>Enter the hotel information below.</p>

    @if($errors->any())
        <div class="error">
            <strong>Please fix the following errors:</strong>

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.hotels.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label for="name">Hotel Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Enter hotel name"
            required
        >

        <label for="location">Location</label>
        <input
            type="text"
            id="location"
            name="location"
            value="{{ old('location') }}"
            placeholder="Enter hotel location"
            required
        >

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            placeholder="Enter hotel description"
            required
        >{{ old('description') }}</textarea>

        <label for="image">Hotel Image (Optional)</label>
        <input
            type="file"
            id="image"
            name="image"
            accept="image/jpeg,image/png,image/webp"
        >

        <p class="note">Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 5MB.</p>

        <button type="submit">Save Hotel</button>

        <label>Features & Amenities</label>

        @forelse (\App\Models\Feature::orderBy('name')->get() as $feature)

            <div style="margin: 10px 0;">

                <label style="display: inline; font-weight: normal;">

                    <input
                        type="checkbox"
                        name="features[]"
                        value="{{ $feature->id }}"
                        style="width: auto;"
                        {{ in_array($feature->id, old('features', [])) ? 'checked' : '' }}
                    >

                    {{ $feature->name }}

                </label>

            </div>

        @empty

            <p class="note">No features available. Add features first.</p>

        @endforelse

        <a href="{{ route('admin.hotels.index') }}" class="back-btn">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
