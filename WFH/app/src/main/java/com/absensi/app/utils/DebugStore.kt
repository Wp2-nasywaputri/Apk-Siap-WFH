package com.absensi.app.utils

import android.content.Context
import android.content.SharedPreferences
import android.util.Log

data class DebugState(
    val trackingActive: Boolean,
    val lastLatitude: Double?,
    val lastLongitude: Double?,
    val lastTimestamp: String?,
    val lastIntervalMillis: Long?,
    val lastAttendanceEvent: String?,
    val lastError: String?
)

object DebugStore {

    private lateinit var prefs: SharedPreferences

    fun init(context: Context) {
        prefs = context.getSharedPreferences("debug_prefs", Context.MODE_PRIVATE)
    }

    fun setTrackingActive(active: Boolean) {
        ensureInit()
        prefs.edit().putBoolean("tracking_active", active).apply()
        Log.d("WFH-Debug", "Tracking active=$active")
    }

    fun updateLocation(
        latitude: Double,
        longitude: Double,
        timestamp: String,
        intervalMillis: Long
    ) {
        ensureInit()
        prefs.edit()
            .putFloat("last_lat", latitude.toFloat())
            .putFloat("last_lng", longitude.toFloat())
            .putString("last_ts", timestamp)
            .putLong("last_interval", intervalMillis)
            .apply()
        Log.d("WFH-Debug", "Send location lat=$latitude lng=$longitude ts=$timestamp intervalMs=$intervalMillis")
    }

    fun setAttendanceEvent(event: String) {
        ensureInit()
        prefs.edit().putString("last_attendance", event).apply()
        Log.d("WFH-Debug", "Attendance event: $event")
    }

    fun setError(source: String, message: String?) {
        ensureInit()
        val text = "$source: ${message ?: "unknown"}"
        prefs.edit().putString("last_error", text).apply()
        Log.e("WFH-Debug", text)
    }

    fun getState(): DebugState {
        ensureInit()
        val active = prefs.getBoolean("tracking_active", false)
        val hasLat = prefs.contains("last_lat")
        val hasLng = prefs.contains("last_lng")
        val lat = if (hasLat) prefs.getFloat("last_lat", 0f).toDouble() else null
        val lng = if (hasLng) prefs.getFloat("last_lng", 0f).toDouble() else null
        val ts = prefs.getString("last_ts", null)
        val interval = if (prefs.contains("last_interval")) prefs.getLong("last_interval", 0L) else null
        val attendance = prefs.getString("last_attendance", null)
        val error = prefs.getString("last_error", null)
        return DebugState(
            trackingActive = active,
            lastLatitude = lat,
            lastLongitude = lng,
            lastTimestamp = ts,
            lastIntervalMillis = interval,
            lastAttendanceEvent = attendance,
            lastError = error
        )
    }

    private fun ensureInit() {
        if (!::prefs.isInitialized) {
            throw IllegalStateException("DebugStore not initialized")
        }
    }
}

