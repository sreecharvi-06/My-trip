<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>QTrip</title>
  <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
  <header>
    <h2>QTrip</h2>
    <nav>
      <a href="#">Home</a>
      <a href="#">Explore</a>
    </nav>
  </header>

  <section class="banner">
    <div class="overlay">
      <h1>Welcome to QTrip</h1>
      <p>Explore the world with fantastic places to venture around</p>
      <input type="text" id="search" placeholder="Search a City" onkeyup="filterCities()" />
    </div>
  </section>

  <section class="cities" id="cities">
    @foreach ($cities as $city)
    <a  href="{{ route('place', ['city'=>$city['id']]) }}">
      <div class="city-card">
        <img src="{{ $city['image'] }}" alt="{{ $city['city'] }}">
        <h3>{{ $city['city'] }}</h3>
        <p>{{ $city['description'] }}</p>
      </div>
      </a>
    @endforeach
  </section>
</body>
</html> 





