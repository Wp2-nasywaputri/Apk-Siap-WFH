package com.absensi.app.utils

import android.content.Context
import android.content.SharedPreferences

class SessionManager(context: Context) {

    private val prefs: SharedPreferences =
        context.getSharedPreferences("session_prefs", Context.MODE_PRIVATE)

    fun saveToken(token: String) {
        prefs.edit().putString("token", token).apply()
    }

    fun getToken(): String? = prefs.getString("token", null)

    fun clear() {
        prefs.edit().clear().apply()
    }

    fun saveUserIdentity(
        name: String,
        nip: String?,
        nik: String?,
        position: String?,
        workUnit: String?
    ) {
        prefs.edit()
            .putString("user_name", name)
            .putString("user_nip", nip)
            .putString("user_nik", nik)
            .putString("user_position", position)
            .putString("user_work_unit", workUnit)
            .apply()
    }

    fun getUserName(): String? = prefs.getString("user_name", null)
    fun getUserNip(): String? = prefs.getString("user_nip", null)
    fun getUserNik(): String? = prefs.getString("user_nik", null)
    fun getUserPosition(): String? = prefs.getString("user_position", null)
    fun getUserWorkUnit(): String? = prefs.getString("user_work_unit", null)
}
