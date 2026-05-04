<?php
interface DataAccess {
    public function insertData($dataObject);
    public function modifyData($dataObject);
    public function removeData($dataObject);
    public function fetchById($dataObject);
    public function fetchAllData();
}
?>