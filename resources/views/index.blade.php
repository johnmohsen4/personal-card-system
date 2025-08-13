<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Personal Cards System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="icon" type="image/png" href="{{ asset('images/personal-card-icon.png') }}" />
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #2f3e46, #354f52);
        }
        .navbar .navbar-brand,
        .navbar .nav-link {
            color: #fff !important;
            font-weight: 500;
        }
        .navbar .dropdown-menu {
            border-radius: 10px;
        }
        /* Card Style */
        .card-container {
            background: #fff;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.2s ease;
        }
        .card-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        }
        .card-name {
            font-weight: bold;
            font-size: 1.4rem;
            color: #2f3e46;
        }
        .card-logo img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 4px;
            border-radius: 10px;
        }
        .qr-code img {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 4px;
            background-color: #fff;
        }
        /* Buttons */
        .btn {
            border-radius: 8px;
        }
        .btn-primary {
            background-color: #007BFF;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-success {
            background-color: #28a745;
            border: none;
        }
        /* Table Styles */
        table th {
            white-space: nowrap;
        }
        table td {
            vertical-align: middle;
        }
        /* Alerts */
        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>
{{-- Alerts --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Personal Cards System</a>
        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        {{ Auth::user()->name ?? 'Admin' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li class="px-3 py-2">
                            <strong>{{ Auth::user()->name ?? 'Admin' }}</strong><br />
                            <small class="text-muted">{{ Auth::user()->Email ?? 'admin@example.com' }}</small>
                        </li>
                        <li><hr class="dropdown-divider" /></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="px-3">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- Main Content --}}
<div class="container mt-4">
    <h2 class="text-center mb-4 fw-bold text-primary">Welcome {{ Auth::user()->name ?? 'Admin' }}</h2>

    {{-- Cards List --}}
    <div class="row">
        @foreach ($cards as $card)
        <div class="col-md-6">
            <div class="card-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="card-name">{{ $card->Name }}</h2>
                    <div class="card-logo">
                        <img src="{{ asset('storage/' . ltrim($card->Company_Logo, '/')) }}" alt="Company Logo" />
                    </div>
                </div>
                <div class="qr-code text-center mb-3">
                    @if($card->qr_code_path)
                        <img src="{{ asset('storage/' . $card->qr_code_path) }}" alt="QR" style="width:120px;height:120px;">
                    @endif
                </div>
                <button class="btn btn-primary btn-sm w-100 mb-3" data-bs-toggle="collapse" data-bs-target="#card-details-{{ $card->id }}">
                    Show Details
                </button>
                <div class="collapse" id="card-details-{{ $card->id }}">
                    <p><strong>Company:</strong> {{ $card->Company }}</p>
                    <p><strong>Position:</strong> {{ $card->Position }}</p>
                    <p><strong>Email:</strong> {{ $card->Email }}</p>
                    <p><strong>Phone:</strong> {{ $card->Phone }}</p>
                    <p><strong>Address:</strong> {{ $card->Address }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        <form action="{{ route('cards.toggleStatus', $card->id) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn {{ $card->is_disabled ? 'btn-success' : 'btn-secondary' }}">
                                {{ $card->is_disabled ? 'Enable' : 'Disable' }}
                            </button>
                        </form>
                        <a href="{{ url('/edit/' . $card->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ url('/delete/' . $card->id) }}" method="POST" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete Card</button>
                        </form>
                        <a href="{{ route('cards.downloadPdf', $card->id) }}" class="btn btn-outline-primary btn-sm">Download PDF</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Action Buttons --}}
    <div class="text-center mt-4 mb-4">
        <a href="{{ url('/addnewcard') }}" class="btn btn-success me-2">Add New Card</a>
        <a href="{{ url('/createuser') }}" class="btn btn-primary me-2">Add New User</a>
        <a href="{{ route('edit.users') }}" class="btn btn-warning me-2">Edit User</a>
        <div class="btn-group">
            <button type="button" class="btn btn-danger dropdown-toggle" data-bs-toggle="dropdown">
                Delete User
            </button>
            <ul class="dropdown-menu">
                @foreach($usersToDelete as $user)
                    <li>
                        <form action="{{ route('destroy.user', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete {{ $user->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item text-danger">
                                {{ $user->name }} ({{ $user->email }})
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Permissions Management --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white fw-bold">Manage Users Permissions</div>
        <div class="card-body">
            <form action="{{ route('bulk.update.permissions') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-secondary">
                            <tr>
                                <th>User</th>
                                <th>Add</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users->where('permission_id',2) as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td><input type="hidden" name="permissions[{{ $user->id }}][can_add]" value="0" /><input type="checkbox" name="permissions[{{ $user->id }}][can_add]" value="1" {{ $user->can_add ? 'checked' : '' }} /></td>
                                    <td><input type="hidden" name="permissions[{{ $user->id }}][can_edit]" value="0" /><input type="checkbox" name="permissions[{{ $user->id }}][can_edit]" value="1" {{ $user->can_edit ? 'checked' : '' }} /></td>
                                    <td><input type="hidden" name="permissions[{{ $user->id }}][can_delete]" value="0" /><input type="checkbox" name="permissions[{{ $user->id }}][can_delete]" value="1" {{ $user->can_delete ? 'checked' : '' }} /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary mt-2">Update All Permissions</button>
            </form>
        </div>
    </div>

    {{-- System Logs --}}
    <h2 class="fw-bold mb-3">System Logs</h2>
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>IP Address</th>
                    <th>MAC Address</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                    <tr>
                        <td>{{ $log->created_at }}</td>
                        <td>{{ $log->user->name ?? 'Unknown User' }}</td>
                        <td>{{ $log->action }}</td>
                        <td>{{ $log->ip_address }}</td>
                        <td>{{ $log->mac_address }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</body>
</html>