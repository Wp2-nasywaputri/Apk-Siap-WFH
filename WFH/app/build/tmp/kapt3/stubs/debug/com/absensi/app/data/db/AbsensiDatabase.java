package com.absensi.app.data.db;

@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000\u001a\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0002\b\'\u0018\u0000 \u00072\u00020\u0001:\u0001\u0007B\u0005\u00a2\u0006\u0002\u0010\u0002J\b\u0010\u0003\u001a\u00020\u0004H&J\b\u0010\u0005\u001a\u00020\u0006H&\u00a8\u0006\b"}, d2 = {"Lcom/absensi/app/data/db/AbsensiDatabase;", "Landroidx/room/RoomDatabase;", "()V", "attendanceDao", "Lcom/absensi/app/data/db/AttendanceDao;", "locationLogDao", "Lcom/absensi/app/data/db/LocationLogDao;", "Companion", "app_debug"})
@androidx.room.Database(entities = {com.absensi.app.data.db.UserEntity.class, com.absensi.app.data.db.AttendanceEntity.class, com.absensi.app.data.db.LocationLogEntity.class}, version = 2, exportSchema = false)
public abstract class AbsensiDatabase extends androidx.room.RoomDatabase {
    @kotlin.jvm.Volatile()
    @org.jetbrains.annotations.Nullable()
    private static volatile com.absensi.app.data.db.AbsensiDatabase instance;
    @org.jetbrains.annotations.NotNull()
    public static final com.absensi.app.data.db.AbsensiDatabase.Companion Companion = null;
    
    public AbsensiDatabase() {
        super();
    }
    
    @org.jetbrains.annotations.NotNull()
    public abstract com.absensi.app.data.db.AttendanceDao attendanceDao();
    
    @org.jetbrains.annotations.NotNull()
    public abstract com.absensi.app.data.db.LocationLogDao locationLogDao();
    
    @kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000\u001a\n\u0002\u0018\u0002\n\u0002\u0010\u0000\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0000\b\u0086\u0003\u0018\u00002\u00020\u0001B\u0007\b\u0002\u00a2\u0006\u0002\u0010\u0002J\u000e\u0010\u0005\u001a\u00020\u00042\u0006\u0010\u0006\u001a\u00020\u0007R\u0010\u0010\u0003\u001a\u0004\u0018\u00010\u0004X\u0082\u000e\u00a2\u0006\u0002\n\u0000\u00a8\u0006\b"}, d2 = {"Lcom/absensi/app/data/db/AbsensiDatabase$Companion;", "", "()V", "instance", "Lcom/absensi/app/data/db/AbsensiDatabase;", "getInstance", "context", "Landroid/content/Context;", "app_debug"})
    public static final class Companion {
        
        private Companion() {
            super();
        }
        
        @org.jetbrains.annotations.NotNull()
        public final com.absensi.app.data.db.AbsensiDatabase getInstance(@org.jetbrains.annotations.NotNull()
        android.content.Context context) {
            return null;
        }
    }
}