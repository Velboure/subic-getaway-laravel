
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feature Details | Subic Getaway</title>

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
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        .detail {
            margin: 20px 0;
        }

        .detail strong {
            display: block;
            margin-bottom: 7px;
        }

        .feature-image {
            width: 100%;
            max-width: 400px;
            height: auto;
            border-radius: 8px;
        }

        .actions {
            margin-top: 25px;
        }

        a {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            margin-right: 8px;
        }

        .edit-btn {
            background: #198754;
        }

        .back-btn {
            background: #6c757d;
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

    <h1>Feature Details</h1>

    <div class="detail">
        <strong>Feature ID</strong>
        {{ $feature->id }}
    </div>

    <div class="detail">
        <strong>Feature Name</strong>
        {{ $feature->name }}
    </div>

    <div class="detail">
        <strong>Description</strong>
        {{ $feature->description ?: 'No description available.' }}
    </div>

    <div class="detail">
        <strong>Image</strong>

        @if($feature->image)
            <img
                src="{{ asset('storage/' . $feature->image) }}"
                alt="{{ $feature->name }}"
                class="feature-image"
            >
        @else
            <p>No image uploaded.</p>
        @endif
    </div>

    <div class="detail">
        <strong>Date Created</strong>
        {{ $feature->created_at->format('F d, Y h:i A') }}
    </div>

    <div class="detail">
        <strong>Last Updated</strong>
        {{ $feature->updated_at->format('F d, Y h:i A') }}
    </div>

    <div class="actions">
        <a href="{{ route('admin.features.edit', $feature->id) }}"
           class="edit-btn">Edit Feature</a>

        <a href="{{ route('admin.features.index') }}"
           class="back-btn">Back to Features</a>
    </div>

</div>

</body>
</html>
