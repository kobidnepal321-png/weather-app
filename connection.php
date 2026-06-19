<?php
// connection.php

// Set headers to allow cross-origin requests and return JSON
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// Define OpenWeatherMap API Key
$API_KEY = "bbaef407b925821f9f7531d557b67da5";

// Get request parameters
if (isset($_GET['q'])) {
    $cityName = htmlspecialchars($_GET['q']);
    fetchCityWeather($cityName, $API_KEY);
} elseif (isset($_GET['lat']) && isset($_GET['lon'])) {
    $latitude = htmlspecialchars($_GET['lat']);
    $longitude = htmlspecialchars($_GET['lon']);
    fetchWeatherByCoordinates($latitude, $longitude, $API_KEY);
} else {
    echo json_encode(["error" => "Invalid request. Please provide a city name or coordinates."]);
    http_response_code(400);
}

/**
 * Fetch weather data by city name.
 */
function fetchCityWeather($cityName, $apiKey) {
    $geoUrl = "http://api.openweathermap.org/geo/1.0/direct?q=$cityName&limit=1&appid=$apiKey";

    $geoResponse = file_get_contents($geoUrl);
    if (!$geoResponse) {
        echo json_encode(["error" => "Failed to fetch coordinates for $cityName"]);
        http_response_code(500);
        return;
    }

    $geoData = json_decode($geoResponse, true);

    if (empty($geoData)) {
        echo json_encode(["error" => "No coordinates found for $cityName"]);
        http_response_code(404);
        return;
    }

    $lat = $geoData[0]['lat'];
    $lon = $geoData[0]['lon'];

    fetchWeatherByCoordinates($lat, $lon, $apiKey, $cityName);
}

/**
 * Fetch weather data by coordinates.
 */
function fetchWeatherByCoordinates($lat, $lon, $apiKey, $cityName = null) {
    $weatherUrl = "http://api.openweathermap.org/data/2.5/forecast?lat=$lat&lon=$lon&appid=$apiKey";

    $weatherResponse = file_get_contents($weatherUrl);
    if (!$weatherResponse) {
        echo json_encode(["error" => "Failed to fetch weather data"]);
        http_response_code(500);
        return;
    }

    $weatherData = json_decode($weatherResponse, true);

    if (!$weatherData || !isset($weatherData['list'])) {
        echo json_encode(["error" => "Invalid weather data received"]);
        http_response_code(500);
        return;
    }

    // Filter unique dates for the 5-day forecast
    $uniqueDates = [];
    $forecast = array_filter($weatherData['list'], function ($item) use (&$uniqueDates) {
        $date = explode(' ', $item['dt_txt'])[0];
        if (!in_array($date, $uniqueDates)) {
            $uniqueDates[] = $date;
            return true;
        }
        return false;
    });

    $response = [
        "city" => $cityName ?? $weatherData['city']['name'],
        "latitude" => $lat,
        "longitude" => $lon,
        "forecast" => array_values($forecast)
    ];

    echo json_encode($response);
}
?>