# TP11 – Localisation mobile et transmission vers un serveur distant 📍

## Aperçu de l'application

Une application Android permettant de récupérer la position GPS du smartphone et d'envoyer les coordonnées vers un serveur PHP qui les stocke dans une base MySQL. L'application demande les permissions nécessaires, affiche les informations de localisation à l'écran et transmet automatiquement les données au serveur.

| Test formulaire HTML | phpMyAdmin après formulaire |
|---------------------|------------------------------|
| <img src="screens/pic1.png" width="400"> | <img src="screens/pic2.png" width="400"> |

| Demande permission GPS | Écran principal (après accord) |
|------------------------|--------------------------------|
| <img src="screens/pic3.png" width="400"> | <img src="screens/pic4.png" width="400"> |

| phpMyAdmin après envoi mobile |
|-------------------------------|
| <img src="screens/pic5.png" width="400"> |

## Fonctionnalités

- **Récupération GPS** : obtention automatique de la latitude et longitude
- **Permissions Android** : gestion dynamique des autorisations (GPS, Internet, IMEI)
- **Envoi au serveur** : transmission des données via requête HTTP POST avec Volley
- **Stockage distant** : enregistrement dans une base MySQL via un script PHP
- **Interface simple** : affichage des coordonnées et statut d'envoi

## Architecture du projet

```
TP11_dev/
├── Partie Mobile (Android Studio)
│   ├── app/src/main/java/com/example/tp11_dev/
│   │   └── MainActivity.java
│   ├── app/src/main/res/layout/
│   │   └── activity_main.xml
│   ├── app/src/main/res/values/
│   │   └── strings.xml
│   ├── app/src/main/AndroidManifest.xml
│   └── app/build.gradle
│
└── Partie Serveur (PHP/MySQL avec MAMP)
    ├── localisation/
    │   ├── class/
    │   │   └── GeoPoint.php
    │   ├── connection/
    │   │   └── DatabaseLink.php
    │   ├── dao/
    │   │   └── DataAccess.php
    │   ├── service/
    │   │   └── GeoStorage.php
    │   ├── recordPosition.php
    │   ├── form_test.html
    │   ├── view_data.php
    │   ├── dashboard.php
    │   └── localisation.sql
```

## Code source complet

### 1. Base de données – `localisation.sql`

```sql
-- Création de la base de données
CREATE DATABASE IF NOT EXISTS localisation
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE localisation;

-- Création de la table pour stocker les positions
CREATE TABLE location_record (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    lat_value DOUBLE NOT NULL,
    lon_value DOUBLE NOT NULL,
    record_datetime DATETIME NOT NULL,
    device_identifier VARCHAR(50) NOT NULL
);
```

### 2. Layout – `res/layout/activity_main.xml`

```xml
<?xml version="1.0" encoding="utf-8"?>
<LinearLayout xmlns:android="http://schemas.android.com/apk/res/android"
    android:layout_width="match_parent"
    android:layout_height="match_parent"
    android:orientation="vertical"
    android:padding="20dp"
    android:background="#F5F5F5">

    <TextView
        android:layout_width="match_parent"
        android:layout_height="wrap_content"
        android:text="📍 GPS Location Tracker"
        android:textSize="24sp"
        android:textStyle="bold"
        android:gravity="center"
        android:textColor="#2196F3"
        android:layout_marginBottom="30dp" />

    <androidx.cardview.widget.CardView
        android:layout_width="match_parent"
        android:layout_height="wrap_content"
        android:layout_marginBottom="20dp"
        app:cardCornerRadius="12dp">

        <LinearLayout
            android:layout_width="match_parent"
            android:layout_height="wrap_content"
            android:orientation="vertical"
            android:padding="16dp">

            <TextView
                android:layout_width="match_parent"
                android:layout_height="wrap_content"
                android:text="📍 Current Location"
                android:textSize="18sp"
                android:textStyle="bold"
                android:layout_marginBottom="10dp" />

            <TextView
                android:id="@+id/locationDisplay"
                android:layout_width="match_parent"
                android:layout_height="wrap_content"
                android:text="Waiting for GPS signal..."
                android:textSize="16sp"
                android:lineSpacingExtra="4dp" />
        </LinearLayout>
    </androidx.cardview.widget.CardView>
</LinearLayout>
```

### 3. Activité principale – `MainActivity.java`

```java
package com.example.tp11_dev;

import android.Manifest;
import android.content.Context;
import android.content.pm.PackageManager;
import android.location.Location;
import android.location.LocationListener;
import android.location.LocationManager;
import android.location.LocationProvider;
import android.os.Bundle;
import android.telephony.TelephonyManager;
import android.widget.TextView;
import android.widget.Toast;
import androidx.annotation.NonNull;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.app.ActivityCompat;
import com.android.volley.AuthFailureError;
import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;
import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.HashMap;
import java.util.Locale;
import java.util.Map;

public class MainActivity extends AppCompatActivity {

    private double currentLatitude = 0.0;
    private double currentLongitude = 0.0;
    private TextView locationDisplay;
    private RequestQueue networkQueue;
    private String serverUrl = "http://VOTRE_IP:8888/localisation/recordPosition.php";
    private static final int PERMISSION_REQUEST_CODE = 100;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);
        
        locationDisplay = findViewById(R.id.locationDisplay);
        networkQueue = Volley.newRequestQueue(this);
        
        checkAndRequestPermissions();
    }
    
    private void checkAndRequestPermissions() {
        String[] permissions = {
            Manifest.permission.ACCESS_FINE_LOCATION,
            Manifest.permission.ACCESS_COARSE_LOCATION,
            Manifest.permission.READ_PHONE_STATE
        };
        
        boolean allGranted = true;
        for (String permission : permissions) {
            if (checkSelfPermission(permission) != PackageManager.PERMISSION_GRANTED) {
                allGranted = false;
                break;
            }
        }
        
        if (!allGranted) {
            requestPermissions(permissions, PERMISSION_REQUEST_CODE);
        } else {
            startLocationTracking();
        }
    }
    
    private void startLocationTracking() {
        LocationManager locationManager = (LocationManager) getSystemService(Context.LOCATION_SERVICE);
        
        if (checkSelfPermission(Manifest.permission.ACCESS_FINE_LOCATION) == PackageManager.PERMISSION_GRANTED) {
            locationManager.requestLocationUpdates(
                LocationManager.GPS_PROVIDER, 60000, 150, new LocationListener() {
                    @Override
                    public void onLocationChanged(@NonNull Location location) {
                        currentLatitude = location.getLatitude();
                        currentLongitude = location.getLongitude();
                        
                        String displayText = String.format(Locale.FRANCE,
                            "Latitude: %.6f\nLongitude: %.6f\n\nSending to server...",
                            currentLatitude, currentLongitude);
                        locationDisplay.setText(displayText);
                        
                        sendToServer(currentLatitude, currentLongitude);
                    }
                    
                    @Override
                    public void onStatusChanged(String provider, int status, Bundle extras) {
                        String statusText = status == LocationProvider.AVAILABLE ? "AVAILABLE" : "UNAVAILABLE";
                        Toast.makeText(MainActivity.this, provider + ": " + statusText, Toast.LENGTH_SHORT).show();
                    }
                    
                    @Override
                    public void onProviderEnabled(@NonNull String provider) {
                        Toast.makeText(MainActivity.this, "GPS Enabled: " + provider, Toast.LENGTH_SHORT).show();
                    }
                    
                    @Override
                    public void onProviderDisabled(@NonNull String provider) {
                        Toast.makeText(MainActivity.this, "GPS Disabled: " + provider, Toast.LENGTH_SHORT).show();
                    }
                }
            );
        }
    }
    
    private void sendToServer(double latitude, double longitude) {
        StringRequest request = new StringRequest(Request.Method.POST, serverUrl,
            response -> {
                Toast.makeText(MainActivity.this, "✅ Data sent!", Toast.LENGTH_SHORT).show();
                locationDisplay.append("\n✅ Server: " + response);
            },
            error -> {
                Toast.makeText(MainActivity.this, "❌ Send failed", Toast.LENGTH_SHORT).show();
                locationDisplay.append("\n❌ Transmission error");
            }
        ) {
            @Override
            protected Map<String, String> getParams() {
                Map<String, String> params = new HashMap<>();
                SimpleDateFormat sdf = new SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.FRANCE);
                
                TelephonyManager tm = (TelephonyManager) getSystemService(Context.TELEPHONY_SERVICE);
                String deviceId = checkSelfPermission(Manifest.permission.READ_PHONE_STATE) == PackageManager.PERMISSION_GRANTED 
                    ? tm.getDeviceId() : "unknown_device";
                
                params.put("latitude_value", String.valueOf(latitude));
                params.put("longitude_value", String.valueOf(longitude));
                params.put("datetime_record", sdf.format(new Date()));
                params.put("device_id", deviceId);
                return params;
            }
        };
        networkQueue.add(request);
    }
}
```

### 4. Manifeste – `AndroidManifest.xml`

```xml
<?xml version="1.0" encoding="utf-8"?>
<manifest xmlns:android="http://schemas.android.com/apk/res/android">

    <uses-permission android:name="android.permission.ACCESS_FINE_LOCATION" />
    <uses-permission android:name="android.permission.ACCESS_COARSE_LOCATION" />
    <uses-permission android:name="android.permission.INTERNET" />
    <uses-permission android:name="android.permission.READ_PHONE_STATE" />

    <application
        android:usesCleartextTraffic="true"
        android:allowBackup="true"
        android:icon="@mipmap/ic_launcher"
        android:label="TP11_GeoLoc">
        
        <activity android:name=".MainActivity"
            android:exported="true">
            <intent-filter>
                <action android:name="android.intent.action.MAIN" />
                <category android:name="android.intent.category.LAUNCHER" />
            </intent-filter>
        </activity>
    </application>
</manifest>
```

### 5. Script PHP – `recordPosition.php`

```php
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
```

## Installation et exécution

### Prérequis serveur (MAMP)
1. Démarrer MAMP (Apache sur port 8888, MySQL sur port 8889)
2. Créer la base `localisation` avec la table `location_record`
3. Copier le dossier `localisation` dans `/Applications/MAMP/htdocs/`
4. Modifier `DatabaseLink.php` avec mot de passe `root`

### Prérequis mobile (Android Studio)
1. Créer un projet avec "Empty Views Activity"
2. API minimum : 24 (Android 7.0)
3. Ajouter la dépendance Volley : `implementation 'com.android.volley:volley:1.2.1'`
4. Remplacer les fichiers par les codes ci-dessus
5. Modifier `serverUrl` avec l'IP de votre Mac (ex: `http://192.168.1.45:8888...`)

### Exécution
1. Démarrer MAMP
2. Lancer l'application sur un appareil physique ou émulateur
3. Accepter les permissions (localisation, téléphone)
4. Activer le GPS sur l'appareil
5. Les positions sont automatiquement envoyées au serveur

## Tests effectués

| Test | Méthode | Résultat |
|------|---------|----------|
| Formulaire HTML | Envoi manuel via `form_test.html` | ✅ Insertion réussie |
| phpMyAdmin (HTML) | Vérification table `location_record` | ✅ 4 enregistrements visibles (pic2) |
| Permission GPS | Premier lancement application | ✅ Dialogue de demande (pic3) |
| Écran principal | Après accord permissions | ✅ Affichage coordonnées (pic4) |
| phpMyAdmin (mobile) | Après envoi depuis smartphone | ✅ Ma position enregistrée (pic5) |

## Points techniques abordés

- **LocationManager** : récupération des coordonnées GPS
- **Permissions dynamiques** : demande et vérification (`checkSelfPermission`, `requestPermissions`)
- **Volley** : envoi de requêtes HTTP POST
- **TelephonyManager** : récupération de l'identifiant du téléphone (IMEI)
- **PHP/MySQL** : réception et stockage des données côté serveur
- **Architecture MVC côté serveur** : classe, DAO, service, connexion
- **Requêtes préparées PDO** : protection contre les injections SQL

## Captures d'écran

| # | Description |
|---|-------------|
| pic1 | Formulaire HTML de test pour l'envoi de positions |
| pic2 | phpMyAdmin après envoi depuis le formulaire HTML |
| pic3 | Dialogue de demande d'accès à la localisation |
| pic4 | Écran principal de l'application après accord |
| pic5 | phpMyAdmin avec ma position réelle enregistrée |

## Dépannage

| Problème | Solution |
|----------|----------|
| L'application ne trouve pas le serveur | Vérifier que téléphone et Mac sont sur le même WiFi |
| Erreur 404 | Vérifier le chemin du script PHP dans `serverUrl` |
| Aucune position | Activer le GPS et vérifier les permissions |
| MySQL refuse la connexion | Vérifier mot de passe `root` dans `DatabaseLink.php` |

---

**Auteur** : ELHEZZAM RANIA  
**Réalisé avec** : Android Studio sur MacOS Apple Silicon M2 (ARM-64 Native) + MAMP
