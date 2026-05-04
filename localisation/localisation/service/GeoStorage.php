<?php
include_once 'dao/DataAccess.php';
include_once 'class/GeoPoint.php';
include_once 'connection/DatabaseLink.php';

class GeoStorage implements DataAccess {
    private $dbLink;

    public function __construct() {
        $this->dbLink = new DatabaseLink();
    }

    public function insertData($geoPoint) {
        $sqlQuery = "INSERT INTO location_record(lat_value, lon_value, record_datetime, device_identifier)
                     VALUES(:latParam, :lonParam, :datetimeParam, :deviceParam)";
        $preparedStmt = $this->dbLink->getDbConnection()->prepare($sqlQuery);
        $preparedStmt->execute([
            ':latParam' => $geoPoint->getLatValue(),
            ':lonParam' => $geoPoint->getLonValue(),
            ':datetimeParam' => $geoPoint->getRecordDatetime(),
            ':deviceParam' => $geoPoint->getDeviceIdentifier()
        ]);
    }

    public function modifyData($dataObject) {
        // Non utilisé dans ce TP
    }

    public function removeData($dataObject) {
        // Non utilisé dans ce TP
    }

    public function fetchById($dataObject) {
        // Non utilisé dans ce TP
    }

    public function fetchAllData() {
        // Non utilisé dans ce TP
    }
}
?>