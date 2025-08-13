<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $card->Name }} - Card</title>
    <link rel="icon" type="image/png" href="{{ asset('images/personal-card-icon.png') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 30px auto;
            padding: 20px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 10px;
            color: #333;
        }
        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #2980b9;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        p {
            font-size: 16px;
            line-height: 1.5;
            margin: 10px 0;
        }
        strong {
            display: inline-block;
            width: 90px;
            color: #2980b9;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        .card-info {
            flex: 1;
        }
        .logo-container {
            margin-left: 30px;
            text-align: center;
            margin-top: 80px;
        }
        .logo-label {
            font-weight: bold;
            color: #2980b9;
            margin-bottom: 8px;
        }
        .company-logo img {
            max-width: 200px;
            max-height: 120px;
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 5px;
            background-color: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

  <div class="card-header">
    <div class="card-info">
      <h1>{{ $card->Name }}</h1>
      <p><strong>Company:</strong> {{ $card->Company }}</p>
      <p><strong>Position:</strong> {{ $card->Position }}</p>
      <p><strong>Email:</strong> {{ $card->Email }}</p>
      <p><strong>Phone:</strong> {{ $card->Phone }}</p>
      <p><strong>Address:</strong> {{ $card->Address }}</p>
    </div>
    
    @if ($card->Company_Logo)
    <div class="logo-container">
      <div class="logo-label">Company Logo</div>
      <div class="company-logo">
        <img src="{{ asset('storage/' . ltrim($card->Company_Logo, '/')) }}" alt="Company Logo">
      </div>
    </div>
    @endif
  </div>

</body>
</html>