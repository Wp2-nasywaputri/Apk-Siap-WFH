package com.absensi.app.data.model

data class HomeLocationResponse(
    val latitude: Double?,
    val longitude: Double?,
    val locked: Boolean
)

data class HomeLocationRequest(
    val latitude: Double,
    val longitude: Double
)

