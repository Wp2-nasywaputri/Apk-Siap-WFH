package com.absensi.app.data.db

import android.content.Context
import androidx.room.Database
import androidx.room.Room
import androidx.room.RoomDatabase

@Database(
    entities = [
        UserEntity::class,
        AttendanceEntity::class,
        LocationLogEntity::class
    ],
    version = 2,
    exportSchema = false
)
abstract class AbsensiDatabase : RoomDatabase() {

    abstract fun attendanceDao(): AttendanceDao
    abstract fun locationLogDao(): LocationLogDao

    companion object {
        @Volatile
        private var instance: AbsensiDatabase? = null

        fun getInstance(context: Context): AbsensiDatabase {
            return instance ?: synchronized(this) {
                instance ?: Room.databaseBuilder(
                    context.applicationContext,
                    AbsensiDatabase::class.java,
                    "absensi.db"
                )
                    .fallbackToDestructiveMigration()
                    .build()
                    .also { instance = it }
            }
        }
    }
}
