package com.absensi.app.data.repository

import com.absensi.app.data.api.AbsensiApi
import com.absensi.app.data.db.AbsensiDatabase
import com.absensi.app.data.db.AttendanceEntity
import com.absensi.app.data.db.LocationLogEntity
import com.absensi.app.data.model.AttendanceRequest
import com.absensi.app.data.model.AttendanceResponse
import com.absensi.app.data.model.AuthRequest
import com.absensi.app.data.model.ChangePasswordRequest
import com.absensi.app.data.model.LocationLogRequest
import com.absensi.app.data.model.SettingsResponse
import com.absensi.app.data.model.HomeLocationRequest
import com.absensi.app.data.model.HomeLocationResponse
import com.absensi.app.utils.SessionManager
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.MultipartBody
import okhttp3.RequestBody
import okhttp3.RequestBody.Companion.asRequestBody
import okhttp3.RequestBody.Companion.toRequestBody
import kotlinx.coroutines.flow.Flow
import java.io.File

class AbsensiRepository(
    private val api: AbsensiApi,
    private val db: AbsensiDatabase,
    private val sessionManager: SessionManager
) {

    val attendances: Flow<List<AttendanceEntity>> = db.attendanceDao().observeAll()

    data class LoginResult(
        val success: Boolean,
        val mustChangePassword: Boolean
    )

    suspend fun login(identity: String, password: String, deviceId: String?): LoginResult {
        val response = api.login(AuthRequest(identity, password, deviceId))
        sessionManager.saveToken(response.token)
        val user = response.user
        sessionManager.saveUserIdentity(
            name = user.name,
            nip = user.nip,
            nik = user.nik,
            position = user.position,
            workUnit = user.workUnit
        )
        val nip = user.nip
        val mustChange = !nip.isNullOrBlank() && nip == password
        return LoginResult(success = true, mustChangePassword = mustChange)
    }

    suspend fun submitAttendance(request: AttendanceRequest) {
        val result = api.submitAttendance(request)
        val entity = AttendanceEntity(
            serverId = result.id,
            date = result.date,
            checkIn = result.checkIn,
            checkOut = result.checkOut,
            synced = true
        )
        db.attendanceDao().upsert(entity)
    }

    suspend fun cacheOfflineAttendance(entity: AttendanceEntity) {
        db.attendanceDao().upsert(entity)
    }

    fun getToken(): String? = sessionManager.getToken()

    private fun stringPart(value: String): RequestBody =
        value.toRequestBody("text/plain".toMediaType())

    suspend fun absenMasuk(
        photoFile: File,
        latitude: Double,
        longitude: Double,
        timestamp: String
    ): AttendanceEntity {
        val imageRequest = photoFile.asRequestBody("image/jpeg".toMediaType())
        val photoPart = MultipartBody.Part.createFormData(
            name = "photo",
            filename = photoFile.name,
            body = imageRequest
        )

        val response = api.absenMasuk(
            photo = photoPart,
            latitude = stringPart(latitude.toString()),
            longitude = stringPart(longitude.toString()),
            timestamp = stringPart(timestamp)
        )

        val entity = AttendanceEntity(
            serverId = response.id,
            date = response.date,
            checkIn = response.checkIn,
            checkOut = response.checkOut,
            synced = true
        )
        db.attendanceDao().upsert(entity)
        return entity
    }

    suspend fun absenPulang(
        latitude: Double,
        longitude: Double,
        timestamp: String
    ): AttendanceEntity {
        val response = api.absenPulang(
            latitude = stringPart(latitude.toString()),
            longitude = stringPart(longitude.toString()),
            timestamp = stringPart(timestamp)
        )

        val entity = AttendanceEntity(
            serverId = response.id,
            date = response.date,
            checkIn = response.checkIn,
            checkOut = response.checkOut,
            synced = true
        )
        db.attendanceDao().upsert(entity)
        return entity
    }

    suspend fun getAttendanceHistory(
        startDate: String,
        endDate: String
    ): List<AttendanceResponse> {
        return api.getAttendanceHistory(startDate, endDate)
    }

    suspend fun changePassword(oldPassword: String, newPassword: String): Boolean {
        val body = ChangePasswordRequest(
            old_password = oldPassword,
            new_password = newPassword
        )
        val response = api.changePassword(body)
        return response.success
    }

    data class TrackingSettings(
        val baseIntervalMinutes: Int,
        val officeLat: Double?,
        val officeLng: Double?,
        val radiusMeters: Double?
    )

    private var cachedTrackingSettings: TrackingSettings? = null

    suspend fun getTrackingSettings(): TrackingSettings {
        cachedTrackingSettings?.let { return it }

        return try {
            val res = api.getSettings()
            val settings = TrackingSettings(
                baseIntervalMinutes = (res.trackingIntervalMinutes ?: 5).coerceAtLeast(1),
                officeLat = res.officeLatitude,
                officeLng = res.officeLongitude,
                radiusMeters = res.radiusMeters
            )
            cachedTrackingSettings = settings
            settings
        } catch (_: Exception) {
            TrackingSettings(
                baseIntervalMinutes = 5,
                officeLat = null,
                officeLng = null,
                radiusMeters = null
            )
        }
    }

    suspend fun saveLocationOffline(
        latitude: Double,
        longitude: Double,
        timestamp: String
    ) {
        val entity = LocationLogEntity(
            serverId = null,
            latitude = latitude,
            longitude = longitude,
            timestamp = timestamp,
            synced = false
        )
        db.locationLogDao().insert(entity)
    }

    suspend fun sendLocationUpdate(
        latitude: Double,
        longitude: Double,
        timestamp: String
    ): Boolean {
        val body = LocationLogRequest(
            latitude = latitude,
            longitude = longitude,
            timestamp = timestamp
        )
        val res = api.sendLocationLog(body)
        return res.success
    }

    suspend fun syncLocationLogs() {
        val pending = db.locationLogDao().getPending()
        for (log in pending) {
            try {
                val ok = sendLocationUpdate(log.latitude, log.longitude, log.timestamp)
                if (ok) {
                    db.locationLogDao().markSynced(log.localId, null)
                } else {
                    break
                }
            } catch (_: Exception) {
                break
            }
        }
    }

    data class ProfileData(
        val name: String?,
        val nip: String?,
        val position: String?,
        val workUnit: String?
    )

    fun getProfile(): ProfileData {
        return ProfileData(
            name = sessionManager.getUserName(),
            nip = sessionManager.getUserNip(),
            position = sessionManager.getUserPosition(),
            workUnit = sessionManager.getUserWorkUnit()
        )
    }

    suspend fun logout() {
        runCatching { api.logout() }
        sessionManager.clear()
        db.clearAllTables()
    }

    suspend fun getHomeLocation(): HomeLocationResponse {
        return api.getHomeLocation()
    }

    suspend fun setHomeLocation(latitude: Double, longitude: Double): Boolean {
        val body = HomeLocationRequest(latitude = latitude, longitude = longitude)
        val res = api.setHomeLocation(body)
        return res.success
    }

    suspend fun reportMockGps() {
        runCatching { api.reportMockGps() }
    }
}
