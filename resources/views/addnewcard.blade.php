<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Card</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/personal-card-icon.png') }}">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            background-color: #fffdf7;
            border: 1px solid #ccc;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }
        .form-control {
            background-color: #f1f0e8;
            border: 2px solid #A2AF9B;
        }
        .btn-primary {
            background-color: #6C757D;
            border: none;
        }
        .btn-primary:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card p-4">
                <h3 class="text-center mb-4">➕ Add New Card</h3>

                <form action="{{ route('cards.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="user_id" class="form-label">👤 Select User</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">-- Choose a User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">📛 Name</label>
                        <input type="text" name="Name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">🏢 Company</label>
                        <input type="text" name="Company" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">💼 Position</label>
                        <input type="text" name="Position" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">✉ Email</label>
                        <input type="email" name="Email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">📞 Phone</label>
                        <input type="text" name="Phone" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">📍 Address</label>
                        <input type="text" name="Address" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">🖼 Company Logo</label>
                        <input type="file" name="Company_Logo" class="form-control">
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary px-5 py-2">💾 Save</button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>