
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Details | Subic Getaway</title>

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
            width: 130px;
        }

        .message-content {
            margin-top: 10px;
            padding: 18px;
            background: #f8f9fa;
            border-radius: 6px;
            line-height: 1.6;
            white-space: pre-wrap;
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

    <h1>Message Details</h1>

    <div class="detail">
        <strong>Name:</strong>
        {{ $message->name }}
    </div>

    <div class="detail">
        <strong>Email:</strong>
        {{ $message->email }}
    </div>

    <div class="detail">
        <strong>Subject:</strong>
        {{ $message->subject ?? 'N/A' }}
    </div>

    <div class="detail">
        <strong>Status:</strong>
        {{ ucfirst($message->status ?? 'New') }}
    </div>

    <div class="detail">
        <strong>Date:</strong>
        {{ $message->created_at->format('F d, Y h:i A') }}
    </div>

    <h3>Message:</h3>

    <div class="message-content">{{ $message->message }}</div>

    <a href="{{ route('admin.messages.index') }}" class="back-btn">
        Back to Messages
    </a>

</div>

</body>
</html>
