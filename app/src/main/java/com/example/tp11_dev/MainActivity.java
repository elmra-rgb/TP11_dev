package com.example.tp11_dev;

import android.os.Bundle;
import android.widget.Button;
import android.widget.TextView;
import android.widget.Toast;
import androidx.appcompat.app.AppCompatActivity;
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

    private TextView locationDisplay;
    private RequestQueue networkQueue;
    private Button btnSendParis, btnSendEiffel, btnSendAuto;

    private String serverUrl = "http://10.0.2.2:8888/localisation/localisation/recordPosition.php";
    private int autoCounter = 0;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        locationDisplay = findViewById(R.id.locationDisplay);
        networkQueue = Volley.newRequestQueue(this);

        // Ajouter des boutons dans l'interface (à modifier dans XML)
        // Pour l'instant, utilisons juste le TextView pour afficher

        locationDisplay.setText("🔒 Mode DÉMO - Aucune permission demandée\n\nCliquez sur les boutons pour tester\n\n(À ajouter dans activity_main.xml)");

        // Envoyer automatiquement quelques positions au démarrage
        sendTestPositions();
    }

    private void sendTestPositions() {
        // Envoyer 3 positions automatiquement
        new Thread(() -> {
            sendPosition(48.856614, 2.3522219, "Paris Centre");
            try { Thread.sleep(3000); } catch (InterruptedException e) {}

            sendPosition(48.858844, 2.294351, "Tour Eiffel");
            try { Thread.sleep(3000); } catch (InterruptedException e) {}

            sendPosition(48.886667, 2.343056, "Montmartre");
        }).start();
    }

    private void sendPosition(double lat, double lon, String name) {
        StringRequest request = new StringRequest(
                Request.Method.POST,
                serverUrl,
                response -> {
                    runOnUiThread(() -> {
                        locationDisplay.append("\n✅ " + name + " envoyé!");
                        Toast.makeText(MainActivity.this, "✅ " + name + " enregistré", Toast.LENGTH_SHORT).show();
                    });
                },
                error -> {
                    runOnUiThread(() -> {
                        locationDisplay.append("\n❌ Échec: " + name);
                        Toast.makeText(MainActivity.this, "❌ Échec pour " + name, Toast.LENGTH_SHORT).show();
                    });
                }
        ) {
            @Override
            protected Map<String, String> getParams() {
                Map<String, String> params = new HashMap<>();
                SimpleDateFormat sdf = new SimpleDateFormat("yyyy-MM-dd HH:mm:ss");
                params.put("latitude_value", String.valueOf(lat));
                params.put("longitude_value", String.valueOf(lon));
                params.put("datetime_record", sdf.format(new Date()));
                params.put("device_id", "DEMO_" + System.currentTimeMillis());
                return params;
            }
        };
        networkQueue.add(request);
    }
}