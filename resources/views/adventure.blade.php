<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $adventure['name'] }} | QTrip</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff;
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
    }

    header nav a:hover {
      text-decoration: underline;
    }

    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 40px;
    }

    .images {
      display: flex;
      gap: 20px;
    }

    .images img {
      width: 48%;
      height: 300px;
      object-fit: cover;
      border-radius: 10px;
    }

    h1 {
      font-size: 32px;
      margin-top: 20px;
      color: #212529;
    }

    h3 {
      font-weight: 400;
      color: #6c757d;
      margin-top: 10px;
      margin-bottom: 20px;
    }

    hr {
      border: none;
      height: 1px;
      background-color: #dee2e6;
      margin: 30px 0;
    }

    .description {
      line-height: 1.7;
      font-size: 16px;
      color: #343a40;
    }

    .sidebar {
      position: absolute;
      right: 80px;
      top: 160px;
      border: 1px solid #dee2e6;
      padding: 20px;
      border-radius: 10px;
      width: 250px;
      background-color: #fff;
    }

    .sidebar h2 {
      color: #dc3545;
      margin-bottom: 10px;
    }

    .sidebar p {
      color: #6c757d;
    }

    .sidebar a {
      color: #f0ad4e;
      text-decoration: none;
      font-weight: 600;
    }

    .sidebar a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <header>
    <h2>QTrip</h2>
    <nav>
      <a href="{{ url('/') }}">Home</a>
      <a href="#">Explore</a>
    </nav>
  </header>

  <div class="container">
    <div class="images">
      <img src="{{ $adventure['images'][0] ?? 'https://via.placeholder.com/400' }}" alt="Adventure Image">
      <img src="{{ $adventure['images'][1] ?? 'https://via.placeholder.com/400' }}" alt="Adventure Image">
      <img src="{{ $adventure['images'][1] ?? 'https://via.placeholder.com/400' }}" alt="Adventure Image">

    </div>

    <h1>{{ $adventure['name'] }}</h1>
    <h3>{{ $adventure['subtitle'] }}</h3>
    <hr>

    <h2>About the Experience</h2>
    <p class="description">{{ $adventure['content'] }}</p>
  </div>

  <div class="sidebar">
    @if($adventure['available'] == false)
      <h2>Sold out !</h2>
      <p>This adventure is currently sold out. But there is a lot more to <a href="{{ url('/') }}">explore</a></p>
    @else
      <h2>Available</h2>
      <p>Price: ₹{{ number_format($adventure['costPerHead']) }} per head</p>
    @endif
  </div>

</body>
</html> -->



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $adventure['name'] }} | QTrip</title>

  <style>
    /* ------------------------------
       General Page Layout
    ------------------------------ */
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff;
      margin: 0;
      padding: 0;
      color: #212529;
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
       Content Layout
    ------------------------------ */
    .container {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      max-width: 1300px;
      margin: 50px auto;
      padding: 0 60px;
      gap: 50px;
    }

    /* ------------------------------
       Left Section (Images + Description)
    ------------------------------ */
    .left-section {
      flex: 2;
    }

    .image-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 20px;
    }

    .main-image {
      width: 100%;
      height: 450px;
      object-fit: cover;
      border-radius: 10px;
    }

    .side-images {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .side-images img {
      width: 100%;
      height: 215px;
      object-fit: cover;
      border-radius: 10px;
    }

    .left-section h1 {
      font-size: 32px;
      margin-top: 25px;
      margin-bottom: 5px;
      font-weight: 600;
    }

    .left-section h3 {
      font-weight: 400;
      color: #6c757d;
      margin-top: 0;
      margin-bottom: 20px;
    }

    hr {
      border: none;
      height: 1px;
      background-color: #dee2e6;
      margin: 30px 0;
    }

    .left-section h2 {
      font-size: 22px;
      margin-bottom: 10px;
    }

    .description {
      line-height: 1.8;
      font-size: 16px;
      color: #343a40;
    }

    /* ------------------------------
       Right Section (Sidebar)
    ------------------------------ */
    .sidebar {
      flex: 1;
      border: 1px solid #dee2e6;
      border-radius: 10px;
      padding: 25px;
      background-color: #fff;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      position: sticky;
      top: 100px;
      height: fit-content;
    }

    .sidebar h2 {
      font-size: 24px;
      margin-bottom: 10px;
      color: #dc3545;
    }

    .sidebar p {
      font-size: 16px;
      color: #6c757d;
      line-height: 1.6;
    }

    .sidebar a {
      color: #f0ad4e;
      text-decoration: none;
      font-weight: 600;
    }

    .sidebar a:hover {
      text-decoration: underline;
    }

    /* ------------------------------
       Available Adventure Styling
    ------------------------------ */
    .available h2 {
      color: #28a745;
    }

    .available button {
      width: 100%;
      padding: 10px;
      background-color: #007bff;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 10px;
    }

    .available button:hover {
      background-color: #0056b3;
    }

    /* ------------------------------
       Responsive Design
    ------------------------------ */
    @media (max-width: 992px) {
      .container {
        flex-direction: column;
        padding: 0 30px;
      }

      .sidebar {
        position: static;
        width: 100%;
      }

      .image-grid {
        grid-template-columns: 1fr;
      }

      .side-images {
        flex-direction: row;
        gap: 15px;
      }

      .side-images img {
        height: 180px;
      }

      .main-image {
        height: 300px;
      }
    }

    @media (max-width: 576px) {
      .left-section h1 {
        font-size: 26px;
      }

      .left-section h3 {
        font-size: 18px;
      }

      .description {
        font-size: 15px;
      }
    }
  </style>
</head>

<body>
  <header>
    <h2>QTrip</h2>
    <nav>
      <a href="{{ url('/') }}">Home</a>
      <a href="#">Explore</a>
    </nav>
  </header>

  <div class="container">
    <!-- Left Section -->
    <div class="left-section">
      <div class="image-grid">
        <img src="{{ $adventure['images'][0] ?? 'https://via.placeholder.com/400' }}" class="main-image" alt="Main Adventure Image">
        <div class="side-images">
          <img src="{{ $adventure['images'][1] ?? 'https://via.placeholder.com/400' }}" alt="Adventure Image">
          <img src="{{ $adventure['images'][2] ?? 'https://via.placeholder.com/400' }}" alt="Adventure Image">
        </div>
      </div>

      <h1>{{ $adventure['name'] }}</h1>
      <h3>{{ $adventure['subtitle'] }}</h3>
      <hr>

      <h2>About the Experience</h2>
      <p class="description">{{ $adventure['content'] }}</p>
    </div>

    <!-- Right Sidebar -->
    <div class="sidebar {{ $adventure['available'] ? 'available' : '' }}">
      @if($adventure['available'] == false)
        <h2>Sold out !</h2>
        <p>This adventure is currently sold out. But there is a lot more to <a href="{{ url('/') }}">explore</a>.</p>
      @else
        <h2>Available</h2>
        <p>Price: ₹{{ number_format($adventure['costPerHead']) }} per head</p>
        <!-- <button>Book Now</button> -->
        <!-- <a href="/place">Explore</a> -->

        


      @endif
    </div>
  </div>
</body>
</html>
