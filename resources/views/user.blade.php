\<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personal Cards System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/personal-card-icon.png') }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <style>
      body {
        background-color: #F3F4F6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }
      .card {
        background-color: #ffffff;
        border: none;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        border-radius: 16px;
        transition: transform 0.3s ease;
      }
      .card:hover {
        transform: translateY(-5px);
      }
      .card-title {
        font-size: 24px;
        font-weight: bold;
      }
      .card-details {
        margin-top: 15px;
      }
      .btn-toggle {
        transition: background-color 0.3s ease;
      }
      .navbar-brand {
        font-weight: bold;
      }
    </style>
  </head>
  <body>  
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="#">Personal Cards System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                <strong>{{ $user->name }}</strong>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li class="dropdown-item">{{ $user->Email }}</li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-block w-100">Logout</button>
                  </form>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Cards Section -->
    <div class="container mt-5">
      <h2 class="mb-4">Welcome, {{ $user->name }}</h2>

      @if($cards->count())
        <div class="row g-4">
          @foreach($cards as $card)
            <div class="col-md-12">
              <div class="card p-4">
                <div class="row align-items-center">
                  <!-- Left Side -->
                  <div class="col-md-6">
                    <h4 class="card-title">{{ $card->Name }}</h4>

                    <!-- Hidden Details -->
                    <div class="card-details" style="display: none;">
                      <p><strong>Company:</strong> {{ $card->Company }}</p>
                      <p><strong>Position:</strong> {{ $card->Position }}</p>
                      <p><strong>Email:</strong> {{ $card->Email }}</p>
                      <p><strong>Phone:</strong> {{ $card->Phone }}</p>
                      <p><strong>Address:</strong> {{ $card->Address }}</p>

                      <a href="{{ url('/edit/' . $card->id) }}" class="btn btn-warning btn-sm me-2">Edit</a>
                      <form action="{{ url('/delete/' . $card->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                      </form>
                    </div>

                    <!-- Show Button -->
                    <button class="btn btn-outline-primary btn-sm mt-3 show-details-btn">Show Details</button>
                  </div>

                  <!-- QR -->
                  <div class="col-md-3 text-center">
                    <p class="mb-1"><strong>QR Code</strong></p>
                    {!! $qrCode ?? '' !!}
                  </div>

                  <!-- Logo -->
                  <div class="col-md-3 text-center">
                    <p class="mb-1"><strong>Company Logo</strong></p>
                    <img src="{{ asset('storage/' . ltrim($card->Company_Logo, '/')) }}" alt="Company Logo" class="img-fluid rounded" style="max-height: 120px;">
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="alert alert-info mt-3">No cards found for this user.</div>
      @endif
    </div>

    <script>
      $('.show-details-btn').on('click', function () {
        const button = $(this);
        const details = button.closest('.col-md-6').find('.card-details');
        details.slideToggle(300, function () {
          button.text(details.is(':visible') ? 'Hide Details' : 'Show Details');
        });
      });
    </script>
  </body>
</html>