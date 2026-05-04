<?php
class DatabaseLink {
    private $dbConnection;

    public function __construct() {
        $serverHost = 'localhost';
        $databaseName = 'localisation';
        $userLogin = 'root';        // MAMP utilise root par défaut
        $userPassword = 'root';     // ⚠️ MAMP utilise "root" comme mot de passe !

        try {
            $this->dbConnection = new PDO(
                "mysql:host=$serverHost;dbname=$databaseName;charset=utf8mb4",
                $userLogin,
                $userPassword
            );
            $this->dbConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (Exception $error) {
            die('Connection failed: ' . $error->getMessage());
        }
    }

    public function getDbConnection() {
        return $this->dbConnection;
    }
}
?>