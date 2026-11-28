<?php
// Your Google Maps Geocoding API key here
$apiKey = 'your_secret_here';

// Address to geocode
$address = '1600 Amphitheatre Parkway, Mountain View, CA';

// Prepare URL
$url = 'https://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($address) . '&key=' . $apiKey;

// Initialize cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

if ($response === false) {
    die('Curl error: ' . curl_error($ch));
}

curl_close($ch);

$data = json_decode($response, true);

if ($data['status'] == 'OK') {
    $location = $data['results'][0]['geometry']['location'];
    $formatted_address = $data['results'][0]['formatted_address'];
    $lat = $location['lat'];
    $lng = $location['lng'];
} else {
    die("Geocoding failed: " . $data['status']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Google Maps PHP Example</title>
    <style>
      /* Set map size */
      #map {
        height: 400px;
        width: 100%;
      }
    </style>
</head>
<body>

<h2>Geocoding Result</h2>
<p><strong>Address:</strong> <?php echo htmlspecialchars($formatted_address); ?></p>
<p><strong>Latitude:</strong> <?php echo $lat; ?></p>
<p><strong>Longitude:</strong> <?php echo $lng; ?></p>

<div id="map"></div>

<!-- Load Google Maps JS API -->
<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $apiKey; ?>"></script>
<script>
  function initMap() {
    const location = { lat: <?php echo $lat; ?>, lng: <?php echo $lng; ?> };

    const map = new google.maps.Map(document.getElementById("map"), {
      zoom: 15,
      center: location,
    });

    const marker = new google.maps.Marker({
      position: location,
      map: map,
      title: "<?php echo addslashes($formatted_address); ?>"
    });
  }

  window.onload = initMap;
</script>

</body>
</html>
