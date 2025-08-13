<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Card</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="{{ asset('images/personal-card-icon.png') }}">
  <style>
    body {
      background-color: #f6f5f2;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .edit-card-container {
      max-width: 600px;
      margin: 50px auto;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border: 1px solid #ddd;
    }

    .form-label {
      font-weight: bold;
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #7a9e9f;
    }

    .btn-primary {
      background-color: #7a9e9f;
      border: none;
    }

    .btn-primary:hover {
      background-color: #5d8283;
    }

    h2 {
      text-align: center;
      color: #4e5e5e;
      margin-bottom: 25px;
    }
  </style>
</head>
<body>

  <div class="container edit-card-container">
    <h2>Edit Personal Card</h2>

    <form action="{{ url('/edit/' . $card->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('POST')

      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="Name" class="form-control" value="{{ $card->Name }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Company</label>
        <input type="text" name="Company" class="form-control" value="{{ $card->Company }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Position</label>
        <input type="text" name="Position" class="form-control" value="{{ $card->Position }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label" select = where $users-Email>Email</label>
        <input type="email" name="Email" class="form-control" value="{{ $card->Email }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="Phone" class="form-control" value="{{ $card->Phone }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <input type="text" name="Address" class="form-control" value="{{ $card->Address }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Company Logo (optional)</label>
        <input type="file" name="Company_Logo" class="form-control">
      </div>

      <div class="d-grid mt-4">
        <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
      </div>

    </form>
  </div>

</body>
</html>