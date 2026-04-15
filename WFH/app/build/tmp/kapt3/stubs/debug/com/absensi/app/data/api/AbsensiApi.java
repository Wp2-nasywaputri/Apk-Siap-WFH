package com.absensi.app.data.api;

@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000l\n\u0002\u0018\u0002\n\u0002\u0010\u0000\n\u0000\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0006\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0010 \n\u0000\n\u0002\u0010\u000e\n\u0002\b\u0003\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0002\b\u0004\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\bf\u0018\u00002\u00020\u0001J6\u0010\u0002\u001a\u00020\u00032\b\b\u0001\u0010\u0004\u001a\u00020\u00052\b\b\u0001\u0010\u0006\u001a\u00020\u00072\b\b\u0001\u0010\b\u001a\u00020\u00072\b\b\u0001\u0010\t\u001a\u00020\u0007H\u00a7@\u00a2\u0006\u0002\u0010\nJ,\u0010\u000b\u001a\u00020\u00032\b\b\u0001\u0010\u0006\u001a\u00020\u00072\b\b\u0001\u0010\b\u001a\u00020\u00072\b\b\u0001\u0010\t\u001a\u00020\u0007H\u00a7@\u00a2\u0006\u0002\u0010\fJ\u0018\u0010\r\u001a\u00020\u000e2\b\b\u0001\u0010\u000f\u001a\u00020\u0010H\u00a7@\u00a2\u0006\u0002\u0010\u0011J(\u0010\u0012\u001a\b\u0012\u0004\u0012\u00020\u00030\u00132\b\b\u0001\u0010\u0014\u001a\u00020\u00152\b\b\u0001\u0010\u0016\u001a\u00020\u0015H\u00a7@\u00a2\u0006\u0002\u0010\u0017J\u000e\u0010\u0018\u001a\u00020\u0019H\u00a7@\u00a2\u0006\u0002\u0010\u001aJ\u000e\u0010\u001b\u001a\u00020\u001cH\u00a7@\u00a2\u0006\u0002\u0010\u001aJ\u0018\u0010\u001d\u001a\u00020\u001e2\b\b\u0001\u0010\u000f\u001a\u00020\u001fH\u00a7@\u00a2\u0006\u0002\u0010 J\u000e\u0010!\u001a\u00020\u000eH\u00a7@\u00a2\u0006\u0002\u0010\u001aJ\u000e\u0010\"\u001a\u00020\u000eH\u00a7@\u00a2\u0006\u0002\u0010\u001aJ\u0018\u0010#\u001a\u00020\u000e2\b\b\u0001\u0010\u000f\u001a\u00020$H\u00a7@\u00a2\u0006\u0002\u0010%J\u0018\u0010&\u001a\u00020\u000e2\b\b\u0001\u0010\u000f\u001a\u00020\'H\u00a7@\u00a2\u0006\u0002\u0010(J\u0018\u0010)\u001a\u00020\u00032\b\b\u0001\u0010\u000f\u001a\u00020*H\u00a7@\u00a2\u0006\u0002\u0010+\u00a8\u0006,"}, d2 = {"Lcom/absensi/app/data/api/AbsensiApi;", "", "absenMasuk", "Lcom/absensi/app/data/model/AttendanceResponse;", "photo", "Lokhttp3/MultipartBody$Part;", "latitude", "Lokhttp3/RequestBody;", "longitude", "timestamp", "(Lokhttp3/MultipartBody$Part;Lokhttp3/RequestBody;Lokhttp3/RequestBody;Lokhttp3/RequestBody;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "absenPulang", "(Lokhttp3/RequestBody;Lokhttp3/RequestBody;Lokhttp3/RequestBody;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "changePassword", "Lcom/absensi/app/data/model/SimpleResponse;", "body", "Lcom/absensi/app/data/model/ChangePasswordRequest;", "(Lcom/absensi/app/data/model/ChangePasswordRequest;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "getAttendanceHistory", "", "startDate", "", "endDate", "(Ljava/lang/String;Ljava/lang/String;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "getHomeLocation", "Lcom/absensi/app/data/model/HomeLocationResponse;", "(Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "getSettings", "Lcom/absensi/app/data/model/SettingsResponse;", "login", "Lcom/absensi/app/data/model/AuthResponse;", "Lcom/absensi/app/data/model/AuthRequest;", "(Lcom/absensi/app/data/model/AuthRequest;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "logout", "reportMockGps", "sendLocationLog", "Lcom/absensi/app/data/model/LocationLogRequest;", "(Lcom/absensi/app/data/model/LocationLogRequest;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "setHomeLocation", "Lcom/absensi/app/data/model/HomeLocationRequest;", "(Lcom/absensi/app/data/model/HomeLocationRequest;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "submitAttendance", "Lcom/absensi/app/data/model/AttendanceRequest;", "(Lcom/absensi/app/data/model/AttendanceRequest;Lkotlin/coroutines/Continuation;)Ljava/lang/Object;", "app_debug"})
public abstract interface AbsensiApi {
    
    @retrofit2.http.POST(value = "api/auth/login")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object login(@retrofit2.http.Body()
    @org.jetbrains.annotations.NotNull()
    com.absensi.app.data.model.AuthRequest body, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.AuthResponse> $completion);
    
    @retrofit2.http.POST(value = "api/absensi")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object submitAttendance(@retrofit2.http.Body()
    @org.jetbrains.annotations.NotNull()
    com.absensi.app.data.model.AttendanceRequest body, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.AttendanceResponse> $completion);
    
    @retrofit2.http.Multipart()
    @retrofit2.http.POST(value = "api/absen/masuk")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object absenMasuk(@retrofit2.http.Part()
    @org.jetbrains.annotations.NotNull()
    okhttp3.MultipartBody.Part photo, @retrofit2.http.Part(value = "latitude")
    @org.jetbrains.annotations.NotNull()
    okhttp3.RequestBody latitude, @retrofit2.http.Part(value = "longitude")
    @org.jetbrains.annotations.NotNull()
    okhttp3.RequestBody longitude, @retrofit2.http.Part(value = "timestamp")
    @org.jetbrains.annotations.NotNull()
    okhttp3.RequestBody timestamp, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.AttendanceResponse> $completion);
    
    @retrofit2.http.Multipart()
    @retrofit2.http.POST(value = "api/absen/pulang")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object absenPulang(@retrofit2.http.Part(value = "latitude")
    @org.jetbrains.annotations.NotNull()
    okhttp3.RequestBody latitude, @retrofit2.http.Part(value = "longitude")
    @org.jetbrains.annotations.NotNull()
    okhttp3.RequestBody longitude, @retrofit2.http.Part(value = "timestamp")
    @org.jetbrains.annotations.NotNull()
    okhttp3.RequestBody timestamp, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.AttendanceResponse> $completion);
    
    @retrofit2.http.POST(value = "api/location-log")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object sendLocationLog(@retrofit2.http.Body()
    @org.jetbrains.annotations.NotNull()
    com.absensi.app.data.model.LocationLogRequest body, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.SimpleResponse> $completion);
    
    @retrofit2.http.POST(value = "api/location-log/mock-gps")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object reportMockGps(@org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.SimpleResponse> $completion);
    
    @retrofit2.http.GET(value = "api/settings")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object getSettings(@org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.SettingsResponse> $completion);
    
    @retrofit2.http.GET(value = "api/home-location")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object getHomeLocation(@org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.HomeLocationResponse> $completion);
    
    @retrofit2.http.POST(value = "api/home-location")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object setHomeLocation(@retrofit2.http.Body()
    @org.jetbrains.annotations.NotNull()
    com.absensi.app.data.model.HomeLocationRequest body, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.SimpleResponse> $completion);
    
    @retrofit2.http.GET(value = "api/absensi")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object getAttendanceHistory(@retrofit2.http.Query(value = "start_date")
    @org.jetbrains.annotations.NotNull()
    java.lang.String startDate, @retrofit2.http.Query(value = "end_date")
    @org.jetbrains.annotations.NotNull()
    java.lang.String endDate, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super java.util.List<com.absensi.app.data.model.AttendanceResponse>> $completion);
    
    @retrofit2.http.POST(value = "api/auth/logout")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object logout(@org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.SimpleResponse> $completion);
    
    @retrofit2.http.POST(value = "api/auth/change-password")
    @org.jetbrains.annotations.Nullable()
    public abstract java.lang.Object changePassword(@retrofit2.http.Body()
    @org.jetbrains.annotations.NotNull()
    com.absensi.app.data.model.ChangePasswordRequest body, @org.jetbrains.annotations.NotNull()
    kotlin.coroutines.Continuation<? super com.absensi.app.data.model.SimpleResponse> $completion);
}