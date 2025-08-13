<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Card PDF</title>
    <link rel="icon" type="image/png" href="{{ asset('images/personal-card-icon.png') }}">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            background-color: #fff;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .card-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 25px;
            border: 1px solid #444;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            background-color: #fafafa;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .info {
            flex: 1;
        }
        h2 {
            font-size: 26px;
            margin-bottom: 15px;
            color: #2c3e50;
            border-bottom: 2px solid #2980b9;
            padding-bottom: 8px;
        }
        p {
            margin: 8px 0;
            font-size: 15px;
        }
        p strong {
            width: 110px;
            display: inline-block;
            color: #2980b9;
        }
        .images {
            margin-top: 25px;
            display: flex;
            gap: 50px;
            align-items: flex-start;
        }
        .image-block {
            text-align: center;
        }
        .image-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #2980b9;
            font-size: 16px;
        }
        .images img {
            max-height: 120px;
            border: 2px solid #ddd;
            border-radius: 8px;
            background: #fff;
            padding: 5px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="card-container">
        <!-- البيانات -->
        <div class="info">
            <h2>{{ $card->Name }}</h2>
            <p><strong>Company:</strong> {{ $card->Company }}</p>
            <p><strong>Position:</strong> {{ $card->Position }}</p>
            <p><strong>Email:</strong> {{ $card->Email }}</p>
            <p><strong>Phone:</strong> {{ $card->Phone }}</p>
            <p><strong>Address:</strong> {{ $card->Address }}</p>
        </div>

    <div class="images">
        @if(file_exists($logoPath))
            <div class="image-block">
                <p class="image-title">Company Logo</p>
                <img src="{{ $logoPath }}" alt="Company Logo">
            </div>
        @endif

        @if(file_exists($qrPath))
            <div class="image-block">
                <p class="image-title">QR Code</p>
                <img src="{{ $qrPath }}" alt="QR Code">
            </div>
        @endif
    </div>
</body>
</html>
