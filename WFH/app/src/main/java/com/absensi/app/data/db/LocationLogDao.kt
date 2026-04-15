package com.absensi.app.data.db

import androidx.room.Dao
import androidx.room.Insert
import androidx.room.OnConflictStrategy
import androidx.room.Query

@Dao
interface LocationLogDao {

    @Query("SELECT * FROM location_logs WHERE synced = 0 ORDER BY timestamp ASC")
    suspend fun getPending(): List<LocationLogEntity>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insert(entity: LocationLogEntity)

    @Query("UPDATE location_logs SET synced = 1, serverId = :serverId WHERE localId = :localId")
    suspend fun markSynced(localId: Long, serverId: Long?)
}

