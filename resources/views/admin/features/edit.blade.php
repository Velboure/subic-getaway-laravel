
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Feature | Subic Getaway</title>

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

        input, textarea {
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

        .current-image {
            width: 180px;
            max-width: 100%;
            height: auto;
            display: block;
            margin: 10px 0;
            border-radius: 6px;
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

    <h1>Edit Feature / Amenity</h1>

    @if($errors->any())
        <div class="error-box">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.features.update', $feature->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label for="name">Feature Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $feature->name) }}"
            required
        >

        <label for="description">Description (Optional)</label>
        <textarea
            id="description"
            name="description"
        >{{ old('description', $feature->description) }}</textarea>

        <label>Current Image</label>

        @if($feature->image)
            <img
                src="{{ asset('storage/' . $feature->image) }}"
                class="current-image"
                alt="{{ $feature->name }}"
            >
        @else
            <p>No image uploaded.</p>
        @endif

        <label for="image">Replace Image (Optional)</label>
        <input
            type="file"
            id="image"
            name="image"
            accept=".jpg,.jpeg,.png,.webp"
        >

        <small>Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 5MB.</small>

        <br>

        <button type="submit">Update Feature</button>

        <a href="{{ route('admin.features.index') }}" class="back-btn">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
