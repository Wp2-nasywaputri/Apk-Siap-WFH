package com.absensi.app.utils

import android.provider.Settings
import android.content.Context

object DeviceUtils {
    fun getDeviceId(context: Context): String {
        return Settings.Secure.getString(
            context.contentResolver,
            Settings.Secure.ANDROID_ID
        ) ?: "unknown"
    }
}

