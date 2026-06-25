<?php
// Sample DB connection
$conn = new mysqli("localhost", "root", "", "sdms");

// Get order_id from URL
$order_id = $_GET['order_id'];

// Fetch address or lat/lng from database
$sql = "SELECT district, state FROM orders WHERE id = $order_id";
$result = $conn->query($sql);

$lat = 12.9716; // Default fallback (e.g., Bangalore)
$lng = 77.5946;

if ($row = $result->fetch_assoc()) {
    $address = $row['district'] . ', ' . $row['state'];

    // You can use stored lat/lng OR geocode this address:
    // Geocode address using Google Maps API
    $address_encoded = urlencode($address);
    $api_key = 'AIzaSyCz9sM3Xw569hzJpjWdjH5gJ_XiIOTk0Hg';
    $geo_url = "https://maps.googleapis.com/maps/api/geocode/json?address=$address_encoded&key=$api_key";

    $geo_data = file_get_contents($geo_url);
    $geo_array = json_decode($geo_data, true);

    if ($geo_array['status'] === 'OK') {
        $lat = $geo_array['results'][0]['geometry']['location']['lat'];
        $lng = $geo_array['results'][0]['geometry']['location']['lng'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Live Delivery Tracking Simulation</title>
  <style>
    #map {
      height: 90vh;
      width: 100%;
    }
  </style>
</head>
<body>
  <h2 style="text-align:center;">Live Order Delivery Simulation</h2>
  <div id="map"></div>

  <script>
    let map, marker, step = 0;

    // Source (Admin location)
    const source = { lat: 12.900650, lng: 74.813172 }; // Example: Bangalore

    // Destination (Customer location from PHP)
    

    const stepsCount = 20;
    let path = [];

    function initMap() {
      map = new google.maps.Map(document.getElementById("map"), {
        center: source,
        zoom: 10,
      });

      marker = new google.maps.Marker({
        position: source,
        map: map,
        icon: "https://maps.google.com/mapfiles/kml/shapes/truck.png",
        title: "Delivery Vehicle",
      });

      // Route line between source and destination
      new google.maps.Polyline({
        path: [source, destination],
        geodesic: true,
        strokeColor: "#FF0000",
        strokeOpacity: 1.0,
        strokeWeight: 2,
        map: map,
      });

      // Interpolated path
      for (let i = 0; i <= stepsCount; i++) {
        const lat = source.lat + (destination.lat - source.lat) * (i / stepsCount);
        const lng = source.lng + (destination.lng - source.lng) * (i / stepsCount);
        path.push({ lat, lng });
      }

      simulateMovement();
    }

    function simulateMovement() {
      const interval = setInterval(() => {
        if (step >= path.length) {
          clearInterval(interval);
          alert("Delivery Completed!");
          return;
        }
        marker.setPosition(path[step]);
        map.setCenter(path[step]);
        step++;
      }, 5000); // every 5 seconds
    }
  </script>

  <!-- Google Maps API Key -->
  <script async
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCz9sM3Xw569hzJpjWdjH5gJ_XiIOTk0Hg&callback=initMap">
  </script>
</body>
</html>



<script>
  const destination = {
    lat: <?php echo $lat; ?>,
    lng: <?php echo $lng; ?>
  };
</script>