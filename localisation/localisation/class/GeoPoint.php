<?php
class GeoPoint {
    private $recordId;
    private $latValue;
    private $lonValue;
    private $recordDatetime;
    private $deviceIdentifier;

    public function __construct($recordId, $latValue, $lonValue, $recordDatetime, $deviceIdentifier) {
        $this->recordId = $recordId;
        $this->latValue = $latValue;
        $this->lonValue = $lonValue;
        $this->recordDatetime = $recordDatetime;
        $this->deviceIdentifier = $deviceIdentifier;
    }

    // Getters
    public function getRecordId() {
        return $this->recordId;
    }

    public function getLatValue() {
        return $this->latValue;
    }

    public function getLonValue() {
        return $this->lonValue;
    }

    public function getRecordDatetime() {
        return $this->recordDatetime;
    }

    public function getDeviceIdentifier() {
        return $this->deviceIdentifier;
    }

    // Setters
    public function setRecordId($recordId) {
        $this->recordId = $recordId;
    }

    public function setLatValue($latValue) {
        $this->latValue = $latValue;
    }

    public function setLonValue($lonValue) {
        $this->lonValue = $lonValue;
    }

    public function setRecordDatetime($recordDatetime) {
        $this->recordDatetime = $recordDatetime;
    }

    public function setDeviceIdentifier($deviceIdentifier) {
        $this->deviceIdentifier = $deviceIdentifier;
    }
}
?>