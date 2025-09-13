<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Weather Notification Bot</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <style>
    #map { height: 400px; margin-top: 30px; }
  </style>
</head>
<body class="bg-light p-5">

<div class="container">
  <div class="card shadow p-4 mb-4">
    <h2 class="mb-3">🌤 Weather Notification Bot</h2>
    <form method="POST" action="run_weather.php">
      <!-- City Dropdown -->
      <div class="mb-3">
        <label class="form-label">Select City</label>
        <select class="form-select" name="city" id="citySelect" required>
          <option value="Tagum City,PH">Tagum City</option>
          <option value="Panabo City,PH">Panabo City</option>
          <option value="Davao City,PH">Davao City</option>
          <option value="Digos City,PH">Digos City</option>
          <option value="Mati City,PH">Mati City</option>
          <option value="Island Garden City of Samal,PH">Island Garden City of Samal</option>
          <option value="Kidapawan City,PH">Kidapawan City</option>
          <option value="Cotabato City,PH">Cotabato City</option>
          <option value="Koronadal City,PH">Koronadal City</option>
          <option value="General Santos City,PH">General Santos City</option>
          <option value="Tacurong City,PH">Tacurong City</option>
          <option value="Polomolok,PH">Polomolok</option>
          <option value="Surallah,PH">Surallah</option>
          <option value="Alabel,PH">Alabel</option>
          <option value="Isulan,PH">Isulan</option>
          <option value="Midsayap,PH">Midsayap</option>
          <option value="Carmen,PH">Carmen</option>
          <option value="Kabacan,PH">Kabacan</option>
          <option value="Buluan,PH">Buluan</option>
          <option value="Pagadian City,PH">Pagadian City</option>
          <option value="Zamboanga City,PH">Zamboanga City</option>
          <option value="Dipolog City,PH">Dipolog City</option>
          <option value="Dapitan City,PH">Dapitan City</option>
          <option value="Ozamiz City,PH">Ozamiz City</option>
          <option value="Tangub City,PH">Tangub City</option>
          <option value="Oroquieta City,PH">Oroquieta City</option>
          <option value="Iligan City,PH">Iligan City</option>
          <option value="Marawi City,PH">Marawi City</option>
          <option value="Cagayan de Oro City,PH">Cagayan de Oro City</option>
          <option value="Valencia City,PH">Valencia City</option>
          <option value="Malaybalay City,PH">Malaybalay City</option>
          <option value="Gingoog City,PH">Gingoog City</option>
          <option value="El Salvador City,PH">El Salvador City</option>
          <option value="Butuan City,PH">Butuan City</option>
          <option value="Bayugan City,PH">Bayugan City</option>
          <option value="Bislig City,PH">Bislig City</option>
          <option value="Tandag City,PH">Tandag City</option>
          <option value="Surigao City,PH">Surigao City</option>
          <option value="San Francisco,PH">San Francisco (Agusan del Sur)</option>
          <option value="Tagbina,PH">Tagbina</option>
          <option value="Barobo,PH">Barobo</option>
          <option value="Compostela,PH">Compostela</option>
          <option value="Monkayo,PH">Monkayo</option>
          <option value="Nabunturan,PH">Nabunturan</option>
          <option value="Laak,PH">Laak</option>
          <option value="Tupi,PH">Tupi</option>
          <option value="T'boli,PH">T'boli</option>
          <option value="Glan,PH">Glan</option>
          <option value="Kiamba,PH">Kiamba</option>
          <option value="Maasim,PH">Maasim</option>
          <option value="Malungon,PH">Malungon</option>
          <option value="Lebak,PH">Lebak</option>
          <option value="Parang,PH">Parang</option>
          <option value="Ampatuan,PH">Ampatuan</option>
          <option value="Shariff Aguak,PH">Shariff Aguak</option>
          <option value="Jolo,PH">Jolo</option>
          <option value="Bongao,PH">Bongao</option>
          <option value="Isabela City,PH">Isabela City</option>
        </select>
      </div>

      <!-- Receiver Email -->
      <div class="mb-3">
        <label class="form-label">Receiver Gmail</label>
        <input type="email" class="form-control" name="receiver" placeholder="example@gmail.com" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Send Weather Email</button>
    </form>
  </div>
  <div class="card shadow p-4" style="border-radius: 1rem;">
    <h4 class="mb-3">📍 City Location Map</h4>
    <div id="map" style="border-radius: 1rem;"></div>
  </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
// Mindanao city coordinates
const cityCoords = {
  "Tagum City,PH": [7.4474, 125.8076],
  "Panabo City,PH": [7.3406, 125.6842],
  "Davao City,PH": [7.1907, 125.4553],
  "Digos City,PH": [6.7497, 125.3576],
  "Mati City,PH": [6.9551, 126.2166],
  "Island Garden City of Samal,PH": [7.0722, 125.7102],
  "Kidapawan City,PH": [7.0083, 125.0896],
  "Cotabato City,PH": [7.2167, 124.2500],
  "Koronadal City,PH": [6.5031, 124.8467],
  "General Santos City,PH": [6.1164, 125.1716],
  "Tacurong City,PH": [6.6908, 124.6766],
  "Polomolok,PH": [6.2217, 125.0647],
  "Surallah,PH": [6.3758, 124.7456],
  "Alabel,PH": [6.1622, 125.2894],
  "Isulan,PH": [6.6297, 124.3964],
  "Midsayap,PH": [7.1908, 124.5281],
  "Carmen,PH": [7.2042, 124.7919],
  "Kabacan,PH": [7.1058, 124.8117],
  "Buluan,PH": [6.7206, 124.8017],
  "Pagadian City,PH": [7.8257, 123.4377],
  "Zamboanga City,PH": [6.9214, 122.0790],
  "Dipolog City,PH": [8.5885, 123.3407],
  "Dapitan City,PH": [8.6578, 123.4233],
  "Ozamiz City,PH": [8.1450, 123.8407],
  "Tangub City,PH": [8.0611, 123.7472],
  "Oroquieta City,PH": [8.4859, 123.8047],
  "Iligan City,PH": [8.2280, 124.2452],
  "Marawi City,PH": [8.0004, 124.2836],
  "Cagayan de Oro City,PH": [8.4542, 124.6319],
  "Valencia City,PH": [7.9064, 125.0946],
  "Malaybalay City,PH": [8.1575, 125.1277],
  "Gingoog City,PH": [8.8186, 125.0986],
  "El Salvador City,PH": [8.5642, 124.5292],
  "Butuan City,PH": [8.9495, 125.5436],
  "Bayugan City,PH": [8.8147, 125.7797],
  "Bislig City,PH": [8.2105, 126.3167],
  "Tandag City,PH": [9.0728, 126.1689],
  "Surigao City,PH": [9.7847, 125.4888],
  "San Francisco,PH": [8.5011, 125.9772],
  "Tagbina,PH": [8.4542, 126.0917],
  "Barobo,PH": [8.5511, 126.1194],
  "Compostela,PH": [7.6736, 126.0817],
  "Monkayo,PH": [7.8158, 126.0458],
  "Nabunturan,PH": [7.6075, 125.9597],
  "Laak,PH": [7.8222, 125.6097],
  "Tupi,PH": [6.3528, 124.9522],
  "T'boli,PH": [6.4022, 124.9431],
  "Glan,PH": [5.8247, 125.4975],
  "Kiamba,PH": [5.9897, 124.6231],
  "Maasim,PH": [5.8578, 125.2817],
  "Malungon,PH": [6.3961, 125.2806],
  "Lebak,PH": [6.6358, 124.2431],
  "Parang,PH": [7.3761, 124.2678],
  "Ampatuan,PH": [6.8667, 124.4667],
  "Shariff Aguak,PH": [6.8667, 124.4333],
  "Jolo,PH": [6.0536, 121.0022],
  "Bongao,PH": [5.0292, 119.7731],
  "Isabela City,PH": [6.7042, 121.9711]
};

let map = L.map('map').setView([7.5, 125.5], 7); // Center Mindanao

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '© OpenStreetMap contributors'
}).addTo(map);

let marker;

// Update map when city is selected
document.getElementById('citySelect').addEventListener('change', function() {
  const city = this.value;
  if (cityCoords[city]) {
    const coords = cityCoords[city];
    map.setView(coords, 11);
    if (marker) map.removeLayer(marker);
    marker = L.marker(coords).addTo(map).bindPopup(city.split(',')[0]).openPopup();
  }
});

// Show marker for default selected city
window.onload = function() {
  const city = document.getElementById('citySelect').value;
  if (cityCoords[city]) {
    const coords = cityCoords[city];
    marker = L.marker(coords).addTo(map).bindPopup(city.split(',')[0]).openPopup();
    map.setView(coords, 11);
  }
};
</script>

</body>
</html>
