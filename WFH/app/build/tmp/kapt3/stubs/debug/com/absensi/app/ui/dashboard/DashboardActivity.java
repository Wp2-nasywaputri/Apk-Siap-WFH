package com.absensi.app.ui.dashboard;

@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000,\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0010\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0002\u0018\u00002\b\u0012\u0004\u0012\u00020\u00020\u0001B\u0005\u00a2\u0006\u0002\u0010\u0003J\u0010\u0010\u0006\u001a\u00020\u00022\u0006\u0010\u0007\u001a\u00020\bH\u0014J\u0012\u0010\t\u001a\u00020\n2\b\u0010\u000b\u001a\u0004\u0018\u00010\fH\u0014J\b\u0010\r\u001a\u00020\nH\u0002R\u000e\u0010\u0004\u001a\u00020\u0005X\u0082.\u00a2\u0006\u0002\n\u0000\u00a8\u0006\u000e"}, d2 = {"Lcom/absensi/app/ui/dashboard/DashboardActivity;", "Lcom/absensi/app/ui/BaseActivity;", "Lcom/absensi/app/ui/dashboard/DashboardViewModel;", "()V", "binding", "Lcom/absensi/app/databinding/ActivityDashboardBinding;", "createViewModel", "repository", "Lcom/absensi/app/data/repository/AbsensiRepository;", "onCreate", "", "savedInstanceState", "Landroid/os/Bundle;", "startLocationService", "app_debug"})
public final class DashboardActivity extends com.absensi.app.ui.BaseActivity<com.absensi.app.ui.dashboard.DashboardViewModel> {
    private com.absensi.app.databinding.ActivityDashboardBinding binding;
    
    public DashboardActivity() {
        super();
    }
    
    @java.lang.Override()
    @org.jetbrains.annotations.NotNull()
    protected com.absensi.app.ui.dashboard.DashboardViewModel createViewModel(@org.jetbrains.annotations.NotNull()
    com.absensi.app.data.repository.AbsensiRepository repository) {
        return null;
    }
    
    @java.lang.Override()
    protected void onCreate(@org.jetbrains.annotations.Nullable()
    android.os.Bundle savedInstanceState) {
    }
    
    private final void startLocationService() {
    }
}