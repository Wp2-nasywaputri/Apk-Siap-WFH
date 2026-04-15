package com.absensi.app.service

import android.content.Context
import androidx.work.CoroutineWorker
import androidx.work.WorkerParameters
import com.absensi.app.AbsensiApp

class SyncWorker(
    appContext: Context,
    params: WorkerParameters
) : CoroutineWorker(appContext, params) {

    override suspend fun doWork(): Result {
        val app = applicationContext as AbsensiApp
        val repository = app.repository

        return try {
            repository.syncLocationLogs()
            Result.success()
        } catch (_: Exception) {
            Result.retry()
        }
    }
}
