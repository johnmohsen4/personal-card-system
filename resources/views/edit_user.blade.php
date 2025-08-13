<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="icon" type="image/png" href="{{ asset('images/personal-card-icon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function fillUserData() {
            const users = @json($users);
            const selectedId = document.getElementById('userSelect').value;
            const user = users.find(u => u.id == selectedId);
            if (user) {
                document.getElementById('name').value = user.name;
                document.getElementById('email').value = user.email;
            } else {
                document.getElementById('name').value = '';
                document.getElementById('email').value = '';
            }
        }
    </script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">Edit User</h4>
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('update.user') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Select User</label>
                    <select id="userSelect" name="user_id" class="form-select" onchange="fillUserData()" required>
                        <option value="">-- Select a user --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password (Leave blank if unchanged)</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">Update User</button>
                <a href="{{ route('cards') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
