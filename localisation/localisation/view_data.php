<?php
// view_data.php - Affiche les dernières positions
include_once 'connection/DatabaseLink.php';

try {
    $db = new DatabaseLink();
    $conn = $db->getDbConnection();
    
    $sql = "SELECT * FROM location_record ORDER BY record_id DESC LIMIT 10";
    $result = $conn->query($sql);
    
    if ($result->rowCount() > 0) {
        echo "<style>
                table {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 12px;
                }
                th {
                    background: #667eea;
                    color: white;
                    padding: 8px;
                    text-align: left;
                }
                td {
                    padding: 6px 8px;
                    border-bottom: 1px solid #ddd;
                }
                tr:hover {
                    background: #f5f5f5;
                }
              </style>";
        
        echo "<table>";
        echo "<tr><th>ID</th><th>Latitude</th><th>Longitude</th><th>Date/Heure</th><th>IMEI</th></tr>";
        
        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>{$row['record_id']}</td>";
            echo "<td>" . number_format($row['lat_value'], 6) . "</td>";
            echo "<td>" . number_format($row['lon_value'], 6) . "</td>";
            echo "<td>{$row['record_datetime']}</td>";
            echo "<td>{$row['device_identifier']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: #999; text-align: center;'>Aucune position enregistrée pour le moment</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
}
?>