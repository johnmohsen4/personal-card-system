@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personal Cards System</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap 3 for Navbar Icons -->
    <link href="//netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css" rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('images/personal-card-icon.png') }}">
        
    <style>
        body {
            background-color: #f7f6f2;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .icon-size {
            font-size: 87px;
        }
        .card-container {
            background: linear-gradient(145deg, #ffffff, #f0eee9);
            border: 2px solid #ccc;
            padding: 25px;
            margin-bottom: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .card-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
        }
        .card-name {
            font-weight: bold;
            font-size: 1.75rem;
            color: #333;
        }
        .card-header-row {
            align-items: center;
        }
        .card-logo img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            border: 2px solid #ddd;
            padding: 5px;
            background-color: white;
        }
        .btn-primary {
            background-color: #007BFF;
            border-color: #007BFF;
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-warning {
            font-weight: bold;
        }
        .btn-danger {
            font-weight: bold;
        }
        .navbar-default {
            background-color: #3E4E50;
            border-color: #2c3e50;
            border-radius: 0;
        }
        .navbar-default .navbar-nav>li>a {
            color: #ffffff;
            font-weight: bold;
        }
        .navbar-default .navbar-brand {
            color: #ffffff;
            font-weight: bold;
        }
        .dropdown-menu {
            background-color: #f8f9fa;
        }
        .dropdown-menu>li>a {
            color: #333;
            /* Animation for collapse */
        .collapse:not(.show) {
            display: block;
            height: 0;
            overflow: hidden;
            transition: height 0.4s ease;
        }

        .collapse.show {
            height: auto;
            transition: height 0.4s ease;
        }
        }
        .dropdown-menu>li>a:hover {
            background-color: #e2e2e2;
        }
        .navbar-login {
            padding: 10px;
            color: #333;
        }
        .navbar-login .icon-size {
            font-size: 50px;
        }
        .navbar-login .navbar-login-session {
            padding: 10px;
            background-color: #f8f9fa;
            border-top: 1px solid #ddd;
        }

    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar navbar-default navbar" role="navigation">
    <div class="container"> 
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span> 
            </button>
        </div>
        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav">
                <li><a href="#">Personal Cards System</a></li>
             </ul>
            <ul class="nav navbar-nav navbar-right">
                <li class="dropdown">
    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
        <span class="glyphicon glyphicon-user"></span> 
        <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>
        <span class="glyphicon glyphicon-chevron-down"></span>
    </a>
    <ul class="dropdown-menu">
        <li>
            <div class="navbar-login">
                <div class="row">
                    <div class="col-lg-4">
                        <p class="text-center">
                            <span class="glyphicon glyphicon-user icon-size"></span>
                        </p>
                    </div>
                    <div class="col-lg-8">
                        <p class="text-left"><strong>{{ Auth::user()->name ?? 'Admin' }}</strong></p>
                        <p class="text-left small">{{ Auth::user()->email ?? 'admin@example.com' }}</p>
                    </div>
                </div>
            </div>
        </li>
        <li class="divider"></li>
        <li>
            <div class="navbar-login navbar-login-session">
                <div class="row">
                    <div class="col-lg-12">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-block">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </li>
    </ul>
</li></li>
            </ul>
        </div>
    </div>
</div>

<!-- Content -->
<div class="container mt-4">
    <h2 class="text-center text-black mb-4">Welcome Admin</h2>

    <div class="row">
        @foreach ($cards as $card)
        <div class="col-md-6">
            <div class="card-container">
                <div class="row card-header-row mb-3">
                    <div class="col-8">
                        <h2 class="card-name">{{ $card->Name }}</h2>
                    </div>
                    <div class="col-2 qr-code">
                        {!! QrCode::size(80)->generate(route('user', ['id' => $card->user_id])) !!}
                    </div>
                    <div class="col-2 card-logo text-end">
                        <img src="{{ asset('storage/' . ltrim($card->Company_Logo, '/')) }}" alt="Company Logo" style="width: 100px; height: 100px; object-fit: contain;" class="img-fluid border rounded shadow-sm"/>
                    </div>
                </div>

                <button class="btn btn-primary btn-sm w-100 mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#card-details-{{ $card->id }}">
                    Show Details
                </button>

                <div class="collapse" id="card-details-{{ $card->id }}">
                    <p><strong>Company:</strong> {{ $card->Company }}</p>
                    <p><strong>Position:</strong> {{ $card->Position }}</p>
                    <p><strong>Email:</strong> {{ $card->Email }}</p>
                    <p><strong>Phone:</strong> {{ $card->Phone }}</p>
                    <p><strong>Address:</strong> {{ $card->Address }}</p>

                    <div class="d-flex justify-content-between">
                        <a href="{{ url('/edit/' . $card->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ url('/delete/' . $card->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center mt-4 mb-4">
        <a href="{{ url('/addnewcard') }}" class="btn btn-success btn-lg">Add New Card</a>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script>
    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(button => {
        button.addEventListener('click', () => {
            const target = document.querySelector(button.dataset.bsTarget);
            if (!target) return;

            if (target.classList.contains('show')) {
                target.style.height = target.scrollHeight + 'px';
                requestAnimationFrame(() => {
                    target.style.transition = 'height 0.4s ease';
                    target.style.height = '0px';
                });
                setTimeout(() => {
                    target.classList.remove('show');
                    target.style.height = '';
                }, 400);
            } else {
                target.classList.add('show');
                const height = target.scrollHeight;
                target.style.height = '0px';
                requestAnimationFrame(() => {
                    target.style.transition = 'height 0.4s ease';
                    target.style.height = height + 'px';
                });
                setTimeout(() => {
                    target.style.height = '';
                }, 400);
            }
        });
    });
</script>
</body>
</html>