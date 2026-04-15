package com.absensi.app.utils;

@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000F\n\u0002\u0018\u0002\n\u0002\u0010\u0000\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0010\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0010\u000e\n\u0002\b\u0005\n\u0002\u0010\u000b\n\u0002\b\u0002\n\u0002\u0010\u0006\n\u0002\b\u0003\n\u0002\u0010\t\n\u0000\b\u00c6\u0002\u0018\u00002\u00020\u0001B\u0007\b\u0002\u00a2\u0006\u0002\u0010\u0002J\b\u0010\u0005\u001a\u00020\u0006H\u0002J\u0006\u0010\u0007\u001a\u00020\bJ\u000e\u0010\t\u001a\u00020\u00062\u0006\u0010\n\u001a\u00020\u000bJ\u000e\u0010\f\u001a\u00020\u00062\u0006\u0010\r\u001a\u00020\u000eJ\u0018\u0010\u000f\u001a\u00020\u00062\u0006\u0010\u0010\u001a\u00020\u000e2\b\u0010\u0011\u001a\u0004\u0018\u00010\u000eJ\u000e\u0010\u0012\u001a\u00020\u00062\u0006\u0010\u0013\u001a\u00020\u0014J&\u0010\u0015\u001a\u00020\u00062\u0006\u0010\u0016\u001a\u00020\u00172\u0006\u0010\u0018\u001a\u00020\u00172\u0006\u0010\u0019\u001a\u00020\u000e2\u0006\u0010\u001a\u001a\u00020\u001bR\u000e\u0010\u0003\u001a\u00020\u0004X\u0082.\u00a2\u0006\u0002\n\u0000\u00a8\u0006\u001c"}, d2 = {"Lcom/absensi/app/utils/DebugStore;", "", "()V", "prefs", "Landroid/content/SharedPreferences;", "ensureInit", "", "getState", "Lcom/absensi/app/utils/DebugState;", "init", "context", "Landroid/content/Context;", "setAttendanceEvent", "event", "", "setError", "source", "message", "setTrackingActive", "active", "", "updateLocation", "latitude", "", "longitude", "timestamp", "intervalMillis", "", "app_debug"})
public final class DebugStore {
    private static android.content.SharedPreferences prefs;
    @org.jetbrains.annotations.NotNull()
    public static final com.absensi.app.utils.DebugStore INSTANCE = null;
    
    private DebugStore() {
        super();
    }
    
    public final void init(@org.jetbrains.annotations.NotNull()
    android.content.Context context) {
    }
    
    public final void setTrackingActive(boolean active) {
    }
    
    public final void updateLocation(double latitude, double longitude, @org.jetbrains.annotations.NotNull()
    java.lang.String timestamp, long intervalMillis) {
    }
    
    public final void setAttendanceEvent(@org.jetbrains.annotations.NotNull()
    java.lang.String event) {
    }
    
    public final void setError(@org.jetbrains.annotations.NotNull()
    java.lang.String source, @org.jetbrains.annotations.Nullable()
    java.lang.String message) {
    }
    
    @org.jetbrains.annotations.NotNull()
    public final com.absensi.app.utils.DebugState getState() {
        return null;
    }
    
    private final void ensureInit() {
    }
}