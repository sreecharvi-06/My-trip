<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>QTrip Adventures</title>

  <style>
    /* ------------------------------
       General Page Layout
    ------------------------------ */
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #ffffff;
      margin: 0;
      padding: 0;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 80px;
      background-color: #e9ecef;
      color: #000;
    }

    header h2 {
      font-size: 28px;
      font-weight: 600;
    }

    header nav a {
      color: #000;
      text-decoration: none;
      margin-left: 25px;
      font-size: 18px;
      transition: 0.3s;
    }

    header nav a:hover {
      text-decoration: underline;
    }

    /* ------------------------------
       Content Section
    ------------------------------ */
    .container {
      max-width: 1400px;
      margin: 60px auto;
      padding: 0 40px;
    }

    .container h1 {
      font-size: 36px;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .container p {
      font-size: 18px;
      color: #6c757d;
      margin-bottom: 40px;
    }

    /* ------------------------------
       Adventure Card Grid
    ------------------------------ */
    .adventure-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .adventure-card {
      display: block;
      border: 1px solid #dee2e6;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background-color: #fff;
      text-decoration: none;
    }

    .adventure-card:hover {
      transform: scale(1.03);
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.12);
    }

    .adventure-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      display: block;
    }

    .adventure-details {
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .adventure-details h3 {
      font-size: 20px;
      font-weight: 600;
      color: #212529;
      margin: 0;
    }

    .adventure-details p {
      font-size: 16px;
      font-weight: 500;
      color: #212529;
      margin: 0;
    }

    /* ------------------------------
       Responsive Adjustments
    ------------------------------ */
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        padding: 20px;
      }

      header h2 {
        margin-bottom: 10px;
      }

      .container {
        padding: 0 20px;
      }

      .container h1 {
        font-size: 30px;
      }

      .adventure-card img {
        height: 200px;
      }
    }

    @media (max-width: 480px) {
      .container h1 {
        font-size: 26px;
      }

      .container p {
        font-size: 16px;
      }

      .adventure-card img {
        height: 180px;
      }
    }
  </style>
</head>

<body>
  <!-- ------------------------------
       Header Section
  ------------------------------ -->
  <header>
    <h2>QTrip</h2>
    <nav>
      <a href="{{ url('/') }}">Home</a>
      <a href="#">Explore</a>
    </nav>
  </header>

  <!-- ------------------------------
       Adventures Section
  ------------------------------ -->
  <div class="container">
    <h1>Explore all adventures</h1>
    <p>Here's a list of adventures that you can explore in city</p>

    <div class="adventure-grid">
      @foreach ($adventures as $adventure)
        <a href="{{ route('adventure.detail', ['id' => $adventure['id']]) }}" class="adventure-card">
          <img src="{{ $adventure['image'] }}" alt="{{ $adventure['name'] }}">
          <div class="adventure-details">
            <h3>{{ $adventure['name'] }}</h3>
            <p>₹{{ number_format($adventure['costPerHead']) }}</p>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</body>
</html>
