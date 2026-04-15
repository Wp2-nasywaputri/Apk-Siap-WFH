package com.absensi.app.data.api

import com.absensi.app.data.model.AttendanceRequest
import com.absensi.app.data.model.AttendanceResponse
import com.absensi.app.data.model.AuthRequest
import com.absensi.app.data.model.AuthResponse
import com.absensi.app.data.model.ChangePasswordRequest
import com.absensi.app.data.model.LocationLogRequest
import com.absensi.app.data.model.SimpleResponse
import com.absensi.app.data.model.SettingsResponse
import com.absensi.app.data.model.HomeLocationRequest
import com.absensi.app.data.model.HomeLocationResponse
import okhttp3.MultipartBody
import okhttp3.RequestBody
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.Header
import retrofit2.http.Multipart
import retrofit2.http.POST
import retrofit2.http.Part
import retrofit2.http.Query

interface AbsensiApi {

    @POST("api/auth/login")
    suspend fun login(
        @Body body: AuthRequest
    ): AuthResponse

    @POST("api/absensi")
    suspend fun submitAttendance(
        @Body body: AttendanceRequest
    ): AttendanceResponse

    @Multipart
    @POST("api/absen/masuk")
    suspend fun absenMasuk(
        @Part photo: MultipartBody.Part,
        @Part("latitude") latitude: RequestBody,
        @Part("longitude") longitude: RequestBody,
        @Part("timestamp") timestamp: RequestBody
    ): AttendanceResponse

    @Multipart
    @POST("api/absen/pulang")
    suspend fun absenPulang(
        @Part("latitude") latitude: RequestBody,
        @Part("longitude") longitude: RequestBody,
        @Part("timestamp") timestamp: RequestBody
    ): AttendanceResponse

    @POST("api/location-log")
    suspend fun sendLocationLog(
        @Body body: LocationLogRequest
    ): SimpleResponse

    @POST("api/location-log/mock-gps")
    suspend fun reportMockGps(): SimpleResponse

    @GET("api/settings")
    suspend fun getSettings(): SettingsResponse

    @GET("api/home-location")
    suspend fun getHomeLocation(): HomeLocationResponse

    @POST("api/home-location")
    suspend fun setHomeLocation(
        @Body body: HomeLocationRequest
    ): SimpleResponse

    @GET("api/absensi")
    suspend fun getAttendanceHistory(
        @Query("start_date") startDate: String,
        @Query("end_date") endDate: String
    ): List<AttendanceResponse>

    @POST("api/auth/logout")
    suspend fun logout(): SimpleResponse

    @POST("api/auth/change-password")
    suspend fun changePassword(
        @Body body: ChangePasswordRequest
    ): SimpleResponse
}
