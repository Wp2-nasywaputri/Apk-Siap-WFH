package com.absensi.app.data.model

data class AuthRequest(
    val identity: String,
    val password: String,
    val device_imei: String?
)

data class AuthResponse(
    val token: String,
    val user: UserDto
)

data class UserDto(
    val id: Long,
    val name: String,
    val email: String?,
    val nip: String?,
    val nik: String?,
    val position: String?,
    val workUnit: String?
)
