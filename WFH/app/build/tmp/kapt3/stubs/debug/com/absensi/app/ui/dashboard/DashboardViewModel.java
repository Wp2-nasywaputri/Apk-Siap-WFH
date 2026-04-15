package com.absensi.app.ui.dashboard;

@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000*\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0003\n\u0002\u0010\u0002\n\u0000\u0018\u00002\u00020\u0001B\r\u0012\u0006\u0010\u0002\u001a\u00020\u0003\u00a2\u0006\u0002\u0010\u0004J\u0006\u0010\f\u001a\u00020\rR\u0014\u0010\u0005\u001a\b\u0012\u0004\u0012\u00020\u00070\u0006X\u0082\u0004\u00a2\u0006\u0002\n\u0000R\u0017\u0010\b\u001a\b\u0012\u0004\u0012\u00020\u00070\t\u00a2\u0006\b\n\u0000\u001a\u0004\b\n\u0010\u000bR\u000e\u0010\u0002\u001a\u00020\u0003X\u0082\u0004\u00a2\u0006\u0002\n\u0000\u00a8\u0006\u000e"}, d2 = {"Lcom/absensi/app/ui/dashboard/DashboardViewModel;", "Lcom/absensi/app/ui/BaseViewModel;", "repository", "Lcom/absensi/app/data/repository/AbsensiRepository;", "(Lcom/absensi/app/data/repository/AbsensiRepository;)V", "_debugState", "Landroidx/lifecycle/MutableLiveData;", "Lcom/absensi/app/utils/DebugState;", "debugState", "Landroidx/lifecycle/LiveData;", "getDebugState", "()Landroidx/lifecycle/LiveData;", "refreshDebug", "", "app_debug"})
public final class DashboardViewModel extends com.absensi.app.ui.BaseViewModel {
    @org.jetbrains.annotations.NotNull()
    private final com.absensi.app.data.repository.AbsensiRepository repository = null;
    @org.jetbrains.annotations.NotNull()
    private final androidx.lifecycle.MutableLiveData<com.absensi.app.utils.DebugState> _debugState = null;
    @org.jetbrains.annotations.NotNull()
    private final androidx.lifecycle.LiveData<com.absensi.app.utils.DebugState> debugState = null;
    
    public DashboardViewModel(@org.jetbrains.annotations.NotNull()
    com.absensi.app.data.repository.AbsensiRepository repository) {
        super(null);
    }
    
    @org.jetbrains.annotations.NotNull()
    public final androidx.lifecycle.LiveData<com.absensi.app.utils.DebugState> getDebugState() {
        return null;
    }
    
    public final void refreshDebug() {
    }
}