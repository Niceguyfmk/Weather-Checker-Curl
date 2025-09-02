<?php
if (isset($_GET['city'])) {
    $city = urlencode($_GET['city']);
    $apiKey = "f8a036fa25c1479f279f253958e2fb5a";
    $url = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric";

    // Initialize cURL
    $ch = curl_init();

    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // return response instead of printing

    // Execute
    $response = curl_exec($ch);

    // Handle errors
    if (curl_errno($ch)) {
        echo "cURL Error: " . curl_error($ch);
    }

    // Close
    curl_close($ch);

    // Decode JSON
    $data = json_decode($response, true);

    if ($data && $data['cod'] == 200) {
        echo "<h2>Weather in " . htmlspecialchars($_GET['city']) . "</h2>";
        echo "Temperature: " . $data['main']['temp'] . "°C<br>";
        echo "Condition: " . $data['weather'][0]['description'] . "<br>";
    } else {
        echo "City not found.";
    }
}
