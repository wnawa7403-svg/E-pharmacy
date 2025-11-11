<!DOCTYPE html>
<?php
{
	require_once "../connection/database_connection.php";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Location Selector Map</title>
    <!-- Include the mapping library -->
    <script>
        let map;
        let marker;

        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: -13.710464891683953, lng:  28.515240669449486 },
                zoom: 8,
            });

            google.maps.event.addListener(map, 'click', function(event) {
                placeMarker(event.latLng);
            });
        }

        function placeMarker(location) {
            if (marker) {
                marker.setMap(null);
            }

            marker = new google.maps.Marker({
                position: location,
                map: map,
                draggable: true,
                title: "Selected location",
            });

            map.setCenter(location);

            // Update the "Physical Address" input value with the selected location
            document.getElementById("locationInput").value = location.lat() + ", " + location.lng();
        }
    </script>
    <style>
        #map {
            height: 400px;
            width: 100%;
        }
    </style>
</head>
<body>
    <h1>Location Selector Map</h1>
    <div id="map"></div>

    <!-- Input field to display selected location -->
    <input type="text" id="locationInput" placeholder="Selected Location" readonly>

    <!-- Your registration form -->
    <form action="register.php" method="post">
        <!-- Other form fields -->
        <!-- Hidden input field to store the selected location -->
        <input type="hidden" id="selectedLocation" name="physical_address">

        <!-- Submit button -->
        <input type="submit" value="Register">
    </form>

    <!-- Load Google Maps API with your API key and callback to initialize the map -->
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC-dFHYjTqEVLndbN2gdvXsx09jfJHmNc8&callback=initMap"></script>
</body>
</html>
