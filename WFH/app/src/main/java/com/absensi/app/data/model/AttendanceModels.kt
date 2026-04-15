package com.absensi.app.data.model

data class AttendanceRequest(
    val latitude: Double,
    val longitude: Double,
    val method: String,
    val timestamp: String,
    val type: String
)

data class AttendanceResponse(
    val id: Long,
    val date: String,
    val checkIn: String?,
    val checkOut: String?,
    val status: String? = null
)

data class LocationLogRequest(
    val latitude: Double,
    val longitude: Double,
    val timestamp: String
)

data class SettingsResponse(
    val trackingIntervalMinutes: Int?,
    val officeLatitude: Double?,
    val officeLongitude: Double?,
    val radiusMeters: Double?
)

data class SimpleResponse(
    val success: Boolean,
    val message: String?
)
