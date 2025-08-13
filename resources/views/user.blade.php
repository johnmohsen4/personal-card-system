<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $user->name }} Cards</title>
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
      padding: 20px;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card-title {
      font-size: 1.5rem;
      font-weight: bold;
      color: #2c3e50;
    }
    .card-details p {
      margin-bottom: 8px;
      font-size: 0.95rem;
    }
    .qr-code img,
    .company-logo img {
      border: 2px solid #ddd;
      border-radius: 8px;
      padding: 4px;
      background: white;
    }
    .btn {
      border-radius: 8px;
    }
    .show-details-btn {
      font-size: 0.85rem;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  @if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  @if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  @endif

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Personal Cards System</a>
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
                  <button type="submit" class="btn btn-danger w-100">Logout</button>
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
    <div class="d-flex justify-content-between align-items-center mb-4">
      <a href="{{ route('cards.create.for.user') }}" class="btn btn-success">+ Add New Card</a>
    </div>

    @if($cards->count())
      <div class="row g-4">
        @foreach($cards as $card)
          <div class="col-12">
            <div class="card" id="card-container-{{ $card->id }}">
              <div class="row align-items-center">
                <!-- Left Side -->
                <div class="col-md-5">
                  <h4 class="card-title">{{ $card->Name }}</h4>
                  <div class="card-details" id="card-details-{{ $card->id }}" style="display: none;">
                    <p><strong>Company:</strong> {{ $card->Company }}</p>
                    <p><strong>Position:</strong> {{ $card->Position }}</p>
                    <p><strong>Email:</strong> {{ $card->Email }}</p>
                    <p><strong>Phone:</strong> {{ $card->Phone }}</p>
                    <p><strong>Address:</strong> {{ $card->Address }}</p>
                    <div class="mt-3">
                      <a href="{{ url('/edit/' . $card->id) }}" class="btn btn-warning btn-sm me-2">Edit</a>
                      <form action="{{ url('/delete/' . $card->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                      </form>
                      <a href="{{ route('cards.downloadPdf', $card->id) }}" class="btn btn-primary btn-sm">Download PDF</a>
                    </div>
                  </div>
                  <button class="btn btn-outline-primary btn-sm show-details-btn">Show Details</button>
                </div>

                <!-- QR -->
                <div class="col-md-3 text-center qr-code">
                  <p class="mb-1"><strong>QR Code</strong></p>
                  @if($card->qr_code_path)
                  <img src="{{ asset('storage/' . $card->qr_code_path) }}" alt="QR" style="width:120px;height:120px;">
                  @endif
                </div>

                <!-- Logo -->
                <div class="col-md-4 text-center company-logo">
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
      const details = button.closest('.col-md-5').find('.card-details');
      details.slideToggle(300, function () {
        button.text(details.is(':visible') ? 'Hide Details' : 'Show Details');
      });
    });
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script>
    function downloadCardPDF(cardId) {
        const { jsPDF } = window.jspdf;
        let cardElement = document.querySelector(#card-container-${cardId});
        html2canvas(cardElement).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jsPDF('p', 'mm', 'a4');
            const imgWidth = 190;
            const imgHeight = (canvas.height * imgWidth) / canvas.width;
            pdf.addImage(imgData, 'PNG', 10, 10, imgWidth, imgHeight);
            pdf.save(card-${cardId}.pdf);
        });
    }
  </script>
</body>
</html>
