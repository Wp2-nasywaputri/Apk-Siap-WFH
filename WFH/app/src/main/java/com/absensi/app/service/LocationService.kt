package com.absensi.app.service

import android.app.Notification
import android.app.NotificationChannel
import android.app.NotificationManager
import android.app.Service
import android.content.Context
import android.content.Intent
import android.os.Build
import android.os.BatteryManager
import android.os.IBinder
import android.util.Log
import com.absensi.app.AbsensiApp
import androidx.core.app.NotificationCompat
import com.absensi.app.utils.DebugStore
import com.absensi.app.utils.GPSHelper
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.SupervisorJob
import kotlinx.coroutines.cancel
import kotlinx.coroutines.delay
import kotlinx.coroutines.launch
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale

class LocationService : Service() {

    private val scope = CoroutineScope(SupervisorJob() + Dispatchers.Default)

    override fun onBind(intent: Intent?): IBinder? = null

    override fun onCreate() {
        super.onCreate()
        startForeground(1, createNotification())
        DebugStore.setTrackingActive(true)
        scope.launch { trackingLoop() }
    }

    override fun onDestroy() {
        DebugStore.setTrackingActive(false)
        scope.cancel()
        super.onDestroy()
    }

    private fun createNotification(): Notification {
        val channelId = "location_channel"
        val manager = getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager

        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            val channel = NotificationChannel(
                channelId,
                "Location Tracking",
                NotificationManager.IMPORTANCE_LOW
            )
            manager.createNotificationChannel(channel)
        }

        return NotificationCompat.Builder(this, channelId)
            .setSmallIcon(android.R.drawable.ic_menu_mylocation)
            .setContentTitle("Absensi WFH")
            .setContentText("Pelacakan lokasi aktif")
            .setOngoing(true)
            .build()
    }

    private suspend fun trackingLoop() {
        val app = applicationContext as AbsensiApp
        val repository = app.repository
        val gpsHelper = GPSHelper(this)
        var settings = repository.getTrackingSettings()

        while (true) {
            val location = runCatching { gpsHelper.getLastKnownLocation() }.getOrNull()
            val now = System.currentTimeMillis()
            val ts = SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault()).format(Date(now))

            if (location != null && !gpsHelper.isMock(location)) {
                val lat = location.latitude
                val lng = location.longitude
                try {
                    val sent = repository.sendLocationUpdate(lat, lng, ts)
                    if (!sent) {
                        repository.saveLocationOffline(lat, lng, ts)
                    }
                    Log.d("WFH-LocationService", "location sent lat=$lat lng=$lng ts=$ts")
                } catch (e: Exception) {
                    DebugStore.setError("LocationService", e.message)
                    repository.saveLocationOffline(lat, lng, ts)
                }
            } else {
                DebugStore.setError("LocationService", "Lokasi tidak tersedia atau GPS palsu terdeteksi. Matikan aplikasi fake GPS.")
                if (location != null && gpsHelper.isMock(location)) {
                    runCatching { scope.launch { repository.reportMockGps() } }
                }
            }

            val delayMillis = computeNextIntervalMillis(settings, location)
            DebugStore.updateLocation(
                latitude = location?.latitude ?: 0.0,
                longitude = location?.longitude ?: 0.0,
                timestamp = ts,
                intervalMillis = delayMillis
            )

            delay(delayMillis)
            settings = repository.getTrackingSettings()
        }
    }

    private fun computeNextIntervalMillis(
        settings: com.absensi.app.data.repository.AbsensiRepository.TrackingSettings,
        location: android.location.Location?
    ): Long {
        val baseMillis = settings.baseIntervalMinutes.coerceAtLeast(1) * 60_000L
        val batteryManager = getSystemService(Context.BATTERY_SERVICE) as BatteryManager
        val level = batteryManager.getIntProperty(BatteryManager.BATTERY_PROPERTY_CAPACITY)
        val isBatteryLow = level in 0..15

        val distanceMeters = if (location != null &&
            settings.officeLat != null && settings.officeLng != null && settings.radiusMeters != null
        ) {
            val result = FloatArray(1)
            android.location.Location.distanceBetween(
                settings.officeLat,
                settings.officeLng,
                location.latitude,
                location.longitude,
                result
            )
            result[0].toDouble()
        } else {
            null
        }

        return when {
            isBatteryLow -> 15 * 60_000L
            distanceMeters != null && distanceMeters <= (settings.radiusMeters ?: 0.0) ->
                10 * 60_000L
            else -> baseMillis.coerceAtMost(2 * 60_000L)
        }
    }
}
