package com.absensi.app

import android.app.Application
import androidx.work.Configuration
import com.absensi.app.data.api.ApiClient
import com.absensi.app.data.db.AbsensiDatabase
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.utils.DebugStore
import com.absensi.app.utils.SessionManager

class AbsensiApp : Application(), Configuration.Provider {

    lateinit var repository: AbsensiRepository
        private set

    override fun onCreate() {
        super.onCreate()

        val sessionManager = SessionManager(this)
        DebugStore.init(this)
        val api = ApiClient.create(sessionManager)
        val db = AbsensiDatabase.getInstance(this)

        repository = AbsensiRepository(api, db, sessionManager)
    }

    override fun getWorkManagerConfiguration(): Configuration {
        return Configuration.Builder()
            .setMinimumLoggingLevel(android.util.Log.INFO)
            .build()
    }
}
