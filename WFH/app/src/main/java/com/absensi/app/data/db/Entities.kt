package com.absensi.app.data.db

import androidx.room.Entity
import androidx.room.PrimaryKey

@Entity(tableName = "users")
data class UserEntity(
    @PrimaryKey val id: Long,
    val name: String,
    val email: String?,
    val nip: String?,
    val nik: String?
)

@Entity(tableName = "attendances")
data class AttendanceEntity(
    @PrimaryKey(autoGenerate = true) val localId: Long = 0,
    val serverId: Long?,
    val date: String,
    val checkIn: String?,
    val checkOut: String?,
    val synced: Boolean
)

@Entity(tableName = "location_logs")
data class LocationLogEntity(
    @PrimaryKey(autoGenerate = true) val localId: Long = 0,
    val serverId: Long?,
    val latitude: Double,
    val longitude: Double,
    val timestamp: String,
    val synced: Boolean
)

