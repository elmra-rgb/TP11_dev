<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include_once 'service/GeoStorage.php';
    saveLocationData();
}

function saveLocationData() {
    $receivedLat = $_POST['latitude_value'];
    $receivedLon = $_POST['longitude_value'];
    $receivedDatetime = $_POST['datetime_record'];
    $receivedDeviceId = $_POST['device_id'];

    $storageService = new GeoStorage();
    $locationPoint = new GeoPoint(null, $receivedLat, $receivedLon, $receivedDatetime, $receivedDeviceId);
    $storageService->insertData($locationPoint);

    echo "Location successfully recorded";
}
?>