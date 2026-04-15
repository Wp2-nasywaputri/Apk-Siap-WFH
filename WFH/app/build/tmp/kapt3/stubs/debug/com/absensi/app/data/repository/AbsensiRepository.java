package com.absensi.app.data.repository;

@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000\u008c\u0001\n\u0002\u0018\u0002\n\u0002\u0010\u0000\n\u0000\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\u0010 \n\u0002\u0018\u0002\n\u0002\b\u0003\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0010\u0006\n\u0002\b\u0002\n\u0002\u0010\u000e\n\u0002\b\u0004\n\u0002\u0010\u0002\n\u0002\b\u0003\n\u0002\u0010\u000b\n\u0002\b\u0004\n\u0002\u0018\u0002\n\u0002\b\u0003\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0003\n\u0002\u0018\u0002\n\u0002\b\u000b\n\u0002\u0018\u0002\n\u0002\b\u0003\n\u0002\u0018\u0002\n\u0002\b\u0006\u0018\u00002\u00020\u0001:\u0003DEFB\u001d\u0012\u0006\u0010\u0002\u001a\u00020\u0003\u0012\u0006\u0010\u0004\u001a\u00020\u0005\u0012\u0006\u0010\u0006\u001a\u00020\u0007\u00a2\u0006\u0002\u0010\bJ.\u0010\u0011\u001a\u00020\f2\u0006\u0010\u0012\u001a\u00020\u00132\u0006\u0010\u0014\u001a\u00020\u00152\u0006\u0010\u0016\u001a\u00020\u00152\u0006\u0010\u0017\u001a\u00020\u0018H\u0086@\u00a2\u0006\u0002\u0010\u0019J&\u0010\u001a\u001a\u00020\f2\u0006\u0010\u0014\u001a\u00020\u00152\u0006\u0010\u0016\u001a\u00020\u00152\u0006\u0010\u0017\u001a\u00020\u0018H\u0086@\u00a2\u0006\u0002\u0010\u001bJ\u0016\u0010\u001c\u001a\u00020\u001d2\u0006\u0010\u001e\u001a\u00020\fH\u0086@\u00a2\u0006\u0002\u0010\u001fJ\u001e\u0010 \u001a\u00020!2\u0006\u0010\"\u001a\u00020\u00182\u0006\u0010#\u001a\u00020\u0018H\u0086@\u00a2\u0006\u0002\u0010$J$\u0010%\u001a\b\u0012\u0004\u0012\u00020&0\u000b2\u0006\u0010\'\u001a\u00020\u00182\u0006\u0010(\u001a\u00020\u0018H\u0086@\u00a2\u0006\u0002\u0010$J\u000e\u0010)\u001a\u00020*H\u0086@\u00a2\u0006\u0002\u0010+J\u0006\u0010,\u001a\u00020-J\b\u0010.\u001a\u0004\u0018\u00010\u0018J\u000e\u0010/\u001a\u00020\u0010H\u0086@\u00a2\u0006\u0002\u0010+J(\u00100\u001a\u0002012\u0006\u00102\u001a\u00020\u00182\u0006\u00103\u001a\u00020\u00182\b\u00104\u001a\u0004\u0018\u00010\u0018H\u0086@\u00a2\u0006\u0002\u00105J\u000e\u00106\u001a\u00020\u001dH\u0086@\u00a2\u0006\u0002\u0010+J\u000e\u00107\u001a\u00020\u001dH\u0086@\u00a2\u0006\u0002\u0010+J&\u00108\u001a\u00020\u001d2\u0006\u0010\u0014\u001a\u00020\u00152\u0006\u0010\u0016\u001a\u00020\u00152\u0006\u0010\u0017\u001a\u00020\u0018H\u0086@\u00a2\u0006\u0002\u0010\u001bJ&\u00109\u001a\u00020!2\u0006\u0010\u0014\u001a\u00020\u00152\u0006\u0010\u0016\u001a\u00020\u00152\u0006\u0010\u0017\u001a\u00020\u0018H\u0086@\u00a2\u0006\u0002\u0010\u001bJ\u001e\u0010:\u001a\u00020!2\u0006\u0010\u0014\u001a\u00020\u00152\u0006\u0010\u0016\u001a\u00020\u0015H\u0086@\u00a2\u0006\u0002\u0010;J\u0010\u0010<\u001a\u00020=2\u0006\u0010>\u001a\u00020\u0018H\u0002J\u0016\u0010?\u001a\u00020\u001d2\u0006\u0010@\u001a\u00020AH\u0086@\u00a2\u0006\u0002\u0010BJ\u000e\u0010C\u001a\u00020\u001dH\u0086@\u00a2\u0006\u0002\u0010+R\u000e\u0010\u0002\u001a\u00020\u0003X\u0082\u0004\u00a2\u0006\u0002\n\u0000R\u001d\u0010\t\u001a\u000e\u0012\n\u0012\b\u0012\u0004\u0012\u00020\f0\u000b0\n\u00a2\u0006\b\n\u0000\u001a\u0004\b\r\u0010\u000eR\u0010\u0010\u000f\u001a\u0004\u0018\u00010\u0010X\u0082\u000e\u00a2\u0006\u0002\n\u0000R\u000e\u0010\u0004\u001a\u00020\u0005X\u0082\u0004\u00a2\u0006\u0002\n\u0000R\u000e\u0010\u0006\u001a\u00020\u0007X\u0082\u0004\u00a2\u0006\u0002\n\u0000\u00a8\u0006G"}, d2 = {"Lcom/absensi/app/data/repository/AbsensiRepository;", "", "api", "Lcom/absensi/app/data/api/AbsensiApi;", "db", "Lcom/absensi/app/data/db/AbsensiDatabase;", "sessionManager", "Lcom/absensi/app/utils/SessionManager;", "(Lcom/absensi/app/data/api/AbsensiApi;Lcom/absensi/app/data/db/AbsensiDatabase;Lcom/absensi/app/utils/SessionManager;)V", "attendances", "Lkotlinx/coroutines/flow/Flow;", "", "Lcom/absensi/app/data/db/AttendanceEntity;", "getAttendances", "()Lkotlinx/coroutines/flow/Flow;", "cachedTrackingSettings", "Lcom/absensi/app/data/repository/AbsensiRepository$TrackingSettings;", "absenMasuk", "photoFile", "Ljava/io/File;", "latitude", "", "longitude", "timestamp", "", "(Ljava/io/File;DDLjava/lang/String;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "absenPulang", "(DDLjava/lang/String;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "cacheOfflineAttendance", "", "entity", "(Lcom/absensi/app/data/db/AttendanceEntity;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "changePassword", "", "oldPassword", "newPassword", "(Ljava/lang/String;Ljava/lang/String;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "getAttendanceHistory", "Lcom/absensi/app/data/model/AttendanceResponse;", "startDate", "endDate", "getHomeLocation", "Lcom/absensi/app/data/model/HomeLocationResponse;", "(Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "getProfile", "Lcom/absensi/app/data/repository/AbsensiRepository$ProfileData;", "getToken", "getTrackingSettings", "login", "Lcom/absensi/app/data/repository/AbsensiRepository$LoginResult;", "identity", "password", "deviceId", "(Ljava/lang/String;Ljava/lang/String;Ljava/lang/String;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "logout", "reportMockGps", "saveLocationOffline", "sendLocationUpdate", "setHomeLocation", "(DDLkotlin/coroutines/Continuation;)Ljava/lang/Object;", "stringPart", "Lokhttp3/RequestBody;", "value", "submitAttendance", "request", "Lcom/absensi/app/data/model/AttendanceRequest;", "(Lcom/absensi/app/data/model/AttendanceRequest;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "syncLocationLogs", "LoginResult", "ProfileData", "TrackingSettings", "app_debug"})
public final class AbsensiRepository {
    @org.jetbrains.annotations.NotNull()
    private final com.absensi.app.data.api.AbsensiApi api = null;
    @org.jetbrains.annotations.NotNull()
    private final com.absensi.app.data.db.AbsensiDatabase db = null;
    @org.jetbrains.annotations.NotNull()
    private final com.absensi.app.utils.SessionManager sessionManager = null;
    @org.jetbrains.annotations.NotNull()
    private final kotlinx.coroutines.flow.Flow<java.util.List<com.absensi.app.data.db.AttendanceEntity>> attendances = null;
    @org.jetbrains.annotations.Nullable()
    private com.absensi.app.data.repository.AbsensiRepository.TrackingSettings cachedTrackingSettings;
    
    public AbsensiRepository(@org.jetbrains.annotations.NotNull()
    com.absensi.app.data.api.AbsensiApi api, @org.jetbrains.annotations.NotNull()
    com.absensi.app.data.db.AbsensiDatabase db, @org.jetbrains.annotations.NotNull()
    com.absensi.app.utils.SessionManager sessionManager) {
        super();
    }
    
    @org.jetbrains.annotations.NotNull()
    public final kotlinx.coroutines.flow.Flow<java.util.List<com.absensi.app.data.db.AttendanceEntity>> getAttendances() {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object login(@org.jetbrains.annotations.NotNull()
    java.lang.String identity, @org.jetbrains.annotations.NotNull()
    java.lang.String password, @org.jetbrains.annotations.Nullable()
    java.lang.String deviceId, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.repository.AbsensiRepository.LoginResult> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object submitAttendance(@org.jetbrains.annotations.NotNull()
    com.absensi.app.data.model.AttendanceRequest request, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super kotlin.Unit> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object cacheOfflineAttendance(@org.jetbrains.annotations.NotNull()
    com.absensi.app.data.db.AttendanceEntity entity, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super kotlin.Unit> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.String getToken() {
        return null;
    }
    
    private final okhttp3.RequestBody stringPart(java.lang.String value) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object absenMasuk(@org.jetbrains.annotations.NotNull()
    java.io.File photoFile, double latitude, double longitude, @org.jetbrains.annotations.NotNull()
    java.lang.String timestamp, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.db.AttendanceEntity> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object absenPulang(double latitude, double longitude, @org.jetbrains.annotations.NotNull()
    java.lang.String timestamp, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.db.AttendanceEntity> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object getAttendanceHistory(@org.jetbrains.annotations.NotNull()
    java.lang.String startDate, @org.jetbrains.annotations.NotNull()
    java.lang.String endDate, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super java.util.List<com.absensi.app.data.model.AttendanceResponse>> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object changePassword(@org.jetbrains.annotations.NotNull()
    java.lang.String oldPassword, @org.jetbrains.annotations.NotNull()
    java.lang.String newPassword, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super java.lang.Boolean> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object getTrackingSettings(@org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.repository.AbsensiRepository.TrackingSettings> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object saveLocationOffline(double latitude, double longitude, @org.jetbrains.annotations.NotNull()
    java.lang.String timestamp, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super kotlin.Unit> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object sendLocationUpdate(double latitude, double longitude, @org.jetbrains.annotations.NotNull()
    java.lang.String timestamp, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super java.lang.Boolean> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object syncLocationLogs(@org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super kotlin.Unit> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.NotNull()
    public final com.absensi.app.data.repository.AbsensiRepository.ProfileData getProfile() {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object logout(@org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super kotlin.Unit> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object getHomeLocation(@org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.HomeLocationResponse> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object setHomeLocation(double latitude, double longitude, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super java.lang.Boolean> $completion) {
        return null;
    }
    
    @org.jetbrains.annotations.Nullable()
    public final java.lang.Object reportMockGps(@org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super kotlin.Unit> $completion) {
        return null;
    }
    
    @kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000\u001e\n\u0002\u0018\u0002\n\u0002\u0010\u0000\n\u0000\n\u0002\u0010\u000b\n\u0002\b\u000b\n\u0002\u0010\b\n\u0000\n\u0002\u0010\u000e\n\u0000\b\u0086\b\u0018\u00002\u00020\u0001B\u0015\u0012\u0006\u0010\u0002\u001a\u00020\u0003\u0012\u0006\u0010\u0004\u001a\u00020\u0003\u00a2\u0006\u0002\u0010\u0005J\t\u0010\t\u001a\u00020\u0003H\u00c6\u0003J\t\u0010\n\u001a\u00020\u0003H\u00c6\u0003J\u001d\u0010\u000b\u001a\u00020\u00002\b\b\u0002\u0010\u0002\u001a\u00020\u00032\b\b\u0002\u0010\u0004\u001a\u00020\u0003H\u00c6\u0001J\u0013\u0010\f\u001a\u00020\u00032\b\u0010\r\u001a\u0004\u0018\u00010\u0001H\u00d6\u0003J\t\u0010\u000e\u001a\u00020\u000fH\u00d6\u0001J\t\u0010\u0010\u001a\u00020\u0011H\u00d6\u0001R\u0011\u0010\u0004\u001a\u00020\u0003\u00a2\u0006\b\n\u0000\u001a\u0004\b\u0006\u0010\u0007R\u0011\u0010\u0002\u001a\u00020\u0003\u00a2\u0006\b\n\u0000\u001a\u0004\b\b\u0010\u0007\u00a8\u0006\u0012"}, d2 = {"Lcom/absensi/app/data/repository/AbsensiRepository$LoginResult;", "", "success", "", "mustChangePassword", "(ZZ)V", "getMustChangePassword", "()Z", "getSuccess", "component1", "component2", "copy", "equals", "other", "hashCode", "", "toString", "", "app_debug"})
    public static final class LoginResult {
        private final boolean success = false;
        private final boolean mustChangePassword = false;
        
        public LoginResult(boolean success, boolean mustChangePassword) {
            super();
        }
        
        public final boolean getSuccess() {
            return false;
        }
        
        public final boolean getMustChangePassword() {
            return false;
        }
        
        public final boolean component1() {
            return false;
        }
        
        public final boolean component2() {
            return false;
        }
        
        @org.jetbrains.annotations.NotNull()
        public final com.absensi.app.data.repository.AbsensiRepository.LoginResult copy(boolean success, boolean mustChangePassword) {
            return null;
        }
        
        @java.lang.Override()
        public boolean equals(@org.jetbrains.annotations.Nullable()
        java.lang.Object other) {
            return false;
        }
        
        @java.lang.Override()
        public int hashCode() {
            return 0;
        }
        
        @java.lang.Override()
        @org.jetbrains.annotations.NotNull()
        public java.lang.String toString() {
            return null;
        }
    }
    
    @kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000\"\n\u0002\u0018\u0002\n\u0002\u0010\u0000\n\u0000\n\u0002\u0010\u000e\n\u0002\b\u000f\n\u0002\u0010\u000b\n\u0002\b\u0002\n\u0002\u0010\b\n\u0002\b\u0002\b\u0086\b\u0018\u00002\u00020\u0001B-\u0012\b\u0010\u0002\u001a\u0004\u0018\u00010\u0003\u0012\b\u0010\u0004\u001a\u0004\u0018\u00010\u0003\u0012\b\u0010\u0005\u001a\u0004\u0018\u00010\u0003\u0012\b\u0010\u0006\u001a\u0004\u0018\u00010\u0003\u00a2\u0006\u0002\u0010\u0007J\u000b\u0010\r\u001a\u0004\u0018\u00010\u0003H\u00c6\u0003J\u000b\u0010\u000e\u001a\u0004\u0018\u00010\u0003H\u00c6\u0003J\u000b\u0010\u000f\u001a\u0004\u0018\u00010\u0003H\u00c6\u0003J\u000b\u0010\u0010\u001a\u0004\u0018\u00010\u0003H\u00c6\u0003J9\u0010\u0011\u001a\u00020\u00002\n\b\u0002\u0010\u0002\u001a\u0004\u0018\u00010\u00032\n\b\u0002\u0010\u0004\u001a\u0004\u0018\u00010\u00032\n\b\u0002\u0010\u0005\u001a\u0004\u0018\u00010\u00032\n\b\u0002\u0010\u0006\u001a\u0004\u0018\u00010\u0003H\u00c6\u0001J\u0013\u0010\u0012\u001a\u00020\u00132\b\u0010\u0014\u001a\u0004\u0018\u00010\u0001H\u00d6\u0003J\t\u0010\u0015\u001a\u00020\u0016H\u00d6\u0001J\t\u0010\u0017\u001a\u00020\u0003H\u00d6\u0001R\u0013\u0010\u0002\u001a\u0004\u0018\u00010\u0003\u00a2\u0006\b\n\u0000\u001a\u0004\b\b\u0010\tR\u0013\u0010\u0004\u001a\u0004\u0018\u00010\u0003\u00a2\u0006\b\n\u0000\u001a\u0004\b\n\u0010\tR\u0013\u0010\u0005\u001a\u0004\u0018\u00010\u0003\u00a2\u0006\b\n\u0000\u001a\u0004\b\u000b\u0010\tR\u0013\u0010\u0006\u001a\u0004\u0018\u00010\u0003\u00a2\u0006\b\n\u0000\u001a\u0004\b\f\u0010\t\u00a8\u0006\u0018"}, d2 = {"Lcom/absensi/app/data/repository/AbsensiRepository$ProfileData;", "", "name", "", "nip", "position", "workUnit", "(Ljava/lang/String;Ljava/lang/String;Ljava/lang/String;Ljava/lang/String;)V", "getName", "()Ljava/lang/String;", "getNip", "getPosition", "getWorkUnit", "component1", "component2", "component3", "component4", "copy", "equals", "", "other", "hashCode", "", "toString", "app_debug"})
    public static final class ProfileData {
        @org.jetbrains.annotations.Nullable()
        private final java.lang.String name = null;
        @org.jetbrains.annotations.Nullable()
        private final java.lang.String nip = null;
        @org.jetbrains.annotations.Nullable()
        private final java.lang.String position = null;
        @org.jetbrains.annotations.Nullable()
        private final java.lang.String workUnit = null;
        
        public ProfileData(@org.jetbrains.annotations.Nullable()
        java.lang.String name, @org.jetbrains.annotations.Nullable()
        java.lang.String nip, @org.jetbrains.annotations.Nullable()
        java.lang.String position, @org.jetbrains.annotations.Nullable()
        java.lang.String workUnit) {
            super();
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.String getName() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.String getNip() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.String getPosition() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.String getWorkUnit() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.String component1() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.String component2() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.String component3() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.String component4() {
            return null;
        }
        
        @org.jetbrains.annotations.NotNull()
        public final com.absensi.app.data.repository.AbsensiRepository.ProfileData copy(@org.jetbrains.annotations.Nullable()
        java.lang.String name, @org.jetbrains.annotations.Nullable()
        java.lang.String nip, @org.jetbrains.annotations.Nullable()
        java.lang.String position, @org.jetbrains.annotations.Nullable()
        java.lang.String workUnit) {
            return null;
        }
        
        @java.lang.Override()
        public boolean equals(@org.jetbrains.annotations.Nullable()
        java.lang.Object other) {
            return false;
        }
        
        @java.lang.Override()
        public int hashCode() {
            return 0;
        }
        
        @java.lang.Override()
        @org.jetbrains.annotations.NotNull()
        public java.lang.String toString() {
            return null;
        }
    }
    
    @kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000&\n\u0002\u0018\u0002\n\u0002\u0010\u0000\n\u0000\n\u0002\u0010\b\n\u0000\n\u0002\u0010\u0006\n\u0002\b\u0011\n\u0002\u0010\u000b\n\u0002\b\u0003\n\u0002\u0010\u000e\n\u0000\b\u0086\b\u0018\u00002\u00020\u0001B+\u0012\u0006\u0010\u0002\u001a\u00020\u0003\u0012\b\u0010\u0004\u001a\u0004\u0018\u00010\u0005\u0012\b\u0010\u0006\u001a\u0004\u0018\u00010\u0005\u0012\b\u0010\u0007\u001a\u0004\u0018\u00010\u0005\u00a2\u0006\u0002\u0010\bJ\t\u0010\u0010\u001a\u00020\u0003H\u00c6\u0003J\u0010\u0010\u0011\u001a\u0004\u0018\u00010\u0005H\u00c6\u0003\u00a2\u0006\u0002\u0010\fJ\u0010\u0010\u0012\u001a\u0004\u0018\u00010\u0005H\u00c6\u0003\u00a2\u0006\u0002\u0010\fJ\u0010\u0010\u0013\u001a\u0004\u0018\u00010\u0005H\u00c6\u0003\u00a2\u0006\u0002\u0010\fJ<\u0010\u0014\u001a\u00020\u00002\b\b\u0002\u0010\u0002\u001a\u00020\u00032\n\b\u0002\u0010\u0004\u001a\u0004\u0018\u00010\u00052\n\b\u0002\u0010\u0006\u001a\u0004\u0018\u00010\u00052\n\b\u0002\u0010\u0007\u001a\u0004\u0018\u00010\u0005H\u00c6\u0001\u00a2\u0006\u0002\u0010\u0015J\u0013\u0010\u0016\u001a\u00020\u00172\b\u0010\u0018\u001a\u0004\u0018\u00010\u0001H\u00d6\u0003J\t\u0010\u0019\u001a\u00020\u0003H\u00d6\u0001J\t\u0010\u001a\u001a\u00020\u001bH\u00d6\u0001R\u0011\u0010\u0002\u001a\u00020\u0003\u00a2\u0006\b\n\u0000\u001a\u0004\b\t\u0010\nR\u0015\u0010\u0004\u001a\u0004\u0018\u00010\u0005\u00a2\u0006\n\n\u0002\u0010\r\u001a\u0004\b\u000b\u0010\fR\u0015\u0010\u0006\u001a\u0004\u0018\u00010\u0005\u00a2\u0006\n\n\u0002\u0010\r\u001a\u0004\b\u000e\u0010\fR\u0015\u0010\u0007\u001a\u0004\u0018\u00010\u0005\u00a2\u0006\n\n\u0002\u0010\r\u001a\u0004\b\u000f\u0010\f\u00a8\u0006\u001c"}, d2 = {"Lcom/absensi/app/data/repository/AbsensiRepository$TrackingSettings;", "", "baseIntervalMinutes", "", "officeLat", "", "officeLng", "radiusMeters", "(ILjava/lang/Double;Ljava/lang/Double;Ljava/lang/Double;)V", "getBaseIntervalMinutes", "()I", "getOfficeLat", "()Ljava/lang/Double;", "Ljava/lang/Double;", "getOfficeLng", "getRadiusMeters", "component1", "component2", "component3", "component4", "copy", "(ILjava/lang/Double;Ljava/lang/Double;Ljava/lang/Double;)Lcom/absensi/app/data/repository/AbsensiRepository$TrackingSettings;", "equals", "", "other", "hashCode", "toString", "", "app_debug"})
    public static final class TrackingSettings {
        private final int baseIntervalMinutes = 0;
        @org.jetbrains.annotations.Nullable()
        private final java.lang.Double officeLat = null;
        @org.jetbrains.annotations.Nullable()
        private final java.lang.Double officeLng = null;
        @org.jetbrains.annotations.Nullable()
        private final java.lang.Double radiusMeters = null;
        
        public TrackingSettings(int baseIntervalMinutes, @org.jetbrains.annotations.Nullable()
        java.lang.Double officeLat, @org.jetbrains.annotations.Nullable()
        java.lang.Double officeLng, @org.jetbrains.annotations.Nullable()
        java.lang.Double radiusMeters) {
            super();
        }
        
        public final int getBaseIntervalMinutes() {
            return 0;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.Double getOfficeLat() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.Double getOfficeLng() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.Double getRadiusMeters() {
            return null;
        }
        
        public final int component1() {
            return 0;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.Double component2() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.Double component3() {
            return null;
        }
        
        @org.jetbrains.annotations.Nullable()
        public final java.lang.Double component4() {
            return null;
        }
        
        @org.jetbrains.annotations.NotNull()
        public final com.absensi.app.data.repository.AbsensiRepository.TrackingSettings copy(int baseIntervalMinutes, @org.jetbrains.annotations.Nullable()
        java.lang.Double officeLat, @org.jetbrains.annotations.Nullable()
        java.lang.Double officeLng, @org.jetbrains.annotations.Nullable()
        java.lang.Double radiusMeters) {
            return null;
        }
        
        @java.lang.Override()
        public boolean equals(@org.jetbrains.annotations.Nullable()
        java.lang.Object other) {
            return false;
        }
        
        @java.lang.Override()
        public int hashCode() {
            return 0;
        }
        
        @java.lang.Override()
        @org.jetbrains.annotations.NotNull()
        public java.lang.String toString() {
            return null;
        }
    }
}