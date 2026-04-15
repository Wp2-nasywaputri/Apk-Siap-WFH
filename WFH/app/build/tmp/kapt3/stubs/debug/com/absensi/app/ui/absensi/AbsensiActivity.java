package com.absensi.app.ui.absensi;

@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000p\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0000\n\u0002\u0010\u0002\n\u0002\b\u0004\n\u0002\u0018\u0002\n\u0000\n\u0002\u0010\u000b\n\u0000\n\u0002\u0010\u000e\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0010\b\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0010\u0011\n\u0000\n\u0002\u0010\u0015\n\u0002\b\u0006\u0018\u0000 +2\b\u0012\u0004\u0012\u00020\u00020\u0001:\u0001+B\u0005\u00a2\u0006\u0002\u0010\u0003J\b\u0010\n\u001a\u00020\u000bH\u0002J\u0010\u0010\f\u001a\u00020\u000b2\u0006\u0010\r\u001a\u00020\tH\u0002J\u0010\u0010\u000e\u001a\u00020\u00022\u0006\u0010\u000f\u001a\u00020\u0010H\u0014J\u0010\u0010\u0011\u001a\u00020\u00122\u0006\u0010\u0013\u001a\u00020\u0014H\u0002J\u001e\u0010\u0015\u001a\u00020\u000b2\u0014\u0010\u0016\u001a\u0010\u0012\u0006\u0012\u0004\u0018\u00010\u0018\u0012\u0004\u0012\u00020\u000b0\u0017H\u0002J\"\u0010\u0019\u001a\u00020\u000b2\u0006\u0010\u001a\u001a\u00020\u001b2\u0006\u0010\u001c\u001a\u00020\u001b2\b\u0010\u001d\u001a\u0004\u0018\u00010\u001eH\u0014J\u0012\u0010\u001f\u001a\u00020\u000b2\b\u0010 \u001a\u0004\u0018\u00010!H\u0014J-\u0010\"\u001a\u00020\u000b2\u0006\u0010\u001a\u001a\u00020\u001b2\u000e\u0010#\u001a\n\u0012\u0006\b\u0001\u0012\u00020\u00140$2\u0006\u0010%\u001a\u00020&H\u0016\u00a2\u0006\u0002\u0010\'J\b\u0010(\u001a\u00020\u000bH\u0002J\b\u0010)\u001a\u00020\u000bH\u0002J\b\u0010*\u001a\u00020\u000bH\u0002R\u000e\u0010\u0004\u001a\u00020\u0005X\u0082.\u00a2\u0006\u0002\n\u0000R\u000e\u0010\u0006\u001a\u00020\u0007X\u0082.\u00a2\u0006\u0002\n\u0000R\u0010\u0010\b\u001a\u0004\u0018\u00010\tX\u0082\u000e\u00a2\u0006\u0002\n\u0000\u00a8\u0006,"}, d2 = {"Lcom/absensi/app/ui/absensi/AbsensiActivity;", "Lcom/absensi/app/ui/BaseActivity;", "Lcom/absensi/app/ui/absensi/AbsensiViewModel;", "()V", "binding", "Lcom/absensi/app/databinding/ActivityAbsensiBinding;", "gpsHelper", "Lcom/absensi/app/utils/GPSHelper;", "tempPhotoFile", "Ljava/io/File;", "absenPulangWithLocation", "", "captureLocationAndAbsenMasuk", "photoFile", "createViewModel", "repository", "Lcom/absensi/app/data/repository/AbsensiRepository;", "hasPermission", "", "permission", "", "launchLocation", "onLocation", "Lkotlin/Function1;", "Landroid/location/Location;", "onActivityResult", "requestCode", "", "resultCode", "data", "Landroid/content/Intent;", "onCreate", "savedInstanceState", "Landroid/os/Bundle;", "onRequestPermissionsResult", "permissions", "", "grantResults", "", "(I[Ljava/lang/String;[I)V", "openCamera", "requestLocationOnlyAndAbsenPulang", "requestPermissionsAndCapture", "Companion", "app_debug"})
public final class AbsensiActivity extends com.absensi.app.ui.BaseActivity<com.absensi.app.ui.absensi.AbsensiViewModel> {
    private com.absensi.app.databinding.ActivityAbsensiBinding binding;
    private com.absensi.app.utils.GPSHelper gpsHelper;
    @org.jetbrains.annotations.Nullable()
    private java.io.File tempPhotoFile;
    private static final int REQ_PERMISSIONS_MASUK = 2001;
    private static final int REQ_PERMISSIONS_PULANG = 2002;
    private static final int REQ_CAMERA_MASUK = 3001;
    @org.jetbrains.annotations.NotNull()
    public static final com.absensi.app.ui.absensi.AbsensiActivity.Companion Companion = null;
    
    public AbsensiActivity() {
        super();
    }
    
    @java.lang.Override()
    @org.jetbrains.annotations.NotNull()
    protected com.absensi.app.ui.absensi.AbsensiViewModel createViewModel(@org.jetbrains.annotations.NotNull()
    com.absensi.app.data.repository.AbsensiRepository repository) {
        return null;
    }
    
    @java.lang.Override()
    protected void onCreate(@org.jetbrains.annotations.Nullable()
    android.os.Bundle savedInstanceState) {
    }
    
    private final void requestPermissionsAndCapture() {
    }
    
    private final void requestLocationOnlyAndAbsenPulang() {
    }
    
    private final boolean hasPermission(java.lang.String permission) {
        return false;
    }
    
    private final void openCamera() {
    }
    
    @java.lang.Override()
    public void onRequestPermissionsResult(int requestCode, @org.jetbrains.annotations.NotNull()
    java.lang.String[] permissions, @org.jetbrains.annotations.NotNull()
    int[] grantResults) {
    }
    
    @java.lang.Override()
    protected void onActivityResult(int requestCode, int resultCode, @org.jetbrains.annotations.Nullable()
    android.content.Intent data) {
    }
    
    private final void captureLocationAndAbsenMasuk(java.io.File photoFile) {
    }
    
    private final void absenPulangWithLocation() {
    }
    
    private final void launchLocation(kotlin.jvm.functions.Function1<? super android.location.Location, kotlin.Unit> onLocation) {
    }
    
    @kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000\u0014\n\u0002\u0018\u0002\n\u0002\u0010\u0000\n\u0002\b\u0002\n\u0002\u0010\b\n\u0002\b\u0003\b\u0086\u0003\u0018\u00002\u00020\u0001B\u0007\b\u0002\u00a2\u0006\u0002\u0010\u0002R\u000e\u0010\u0003\u001a\u00020\u0004X\u0082T\u00a2\u0006\u0002\n\u0000R\u000e\u0010\u0005\u001a\u00020\u0004X\u0082T\u00a2\u0006\u0002\n\u0000R\u000e\u0010\u0006\u001a\u00020\u0004X\u0082T\u00a2\u0006\u0002\n\u0000\u00a8\u0006\u0007"}, d2 = {"Lcom/absensi/app/ui/absensi/AbsensiActivity$Companion;", "", "()V", "REQ_CAMERA_MASUK", "", "REQ_PERMISSIONS_MASUK", "REQ_PERMISSIONS_PULANG", "app_debug"})
    public static final class Companion {
        
        private Companion() {
            super();
        }
    }
}