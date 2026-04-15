package com.absensi.app.ui.riwayat;

@kotlin.Metadata(mv = {1, 9, 0}, k = 1, xi = 48, d1 = {"\u0000@\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0000\n\u0002\u0010\u0002\n\u0002\b\u0002\n\u0002\u0018\u0002\n\u0002\b\u0002\n\u0002\u0010\u000e\n\u0000\n\u0002\u0018\u0002\n\u0000\u0018\u00002\b\u0012\u0004\u0012\u00020\u00020\u0001B\u0005\u00a2\u0006\u0002\u0010\u0003J\u0010\u0010\b\u001a\u00020\u00022\u0006\u0010\t\u001a\u00020\nH\u0014J\b\u0010\u000b\u001a\u00020\fH\u0002J\u0012\u0010\r\u001a\u00020\f2\b\u0010\u000e\u001a\u0004\u0018\u00010\u000fH\u0014J$\u0010\u0010\u001a\u00020\f2\u0006\u0010\u0011\u001a\u00020\u00122\u0012\u0010\u0013\u001a\u000e\u0012\u0004\u0012\u00020\u0012\u0012\u0004\u0012\u00020\f0\u0014H\u0002R\u000e\u0010\u0004\u001a\u00020\u0005X\u0082.\u00a2\u0006\u0002\n\u0000R\u000e\u0010\u0006\u001a\u00020\u0007X\u0082.\u00a2\u0006\u0002\n\u0000\u00a8\u0006\u0015"}, d2 = {"Lcom/absensi/app/ui/riwayat/RiwayatActivity;", "Lcom/absensi/app/ui/BaseActivity;", "Lcom/absensi/app/ui/riwayat/RiwayatViewModel;", "()V", "adapter", "Lcom/absensi/app/ui/riwayat/RiwayatAdapter;", "binding", "Lcom/absensi/app/databinding/ActivityRiwayatBinding;", "createViewModel", "repository", "Lcom/absensi/app/data/repository/AbsensiRepository;", "loadHistory", "", "onCreate", "savedInstanceState", "Landroid/os/Bundle;", "showDatePicker", "initial", "", "onSelected", "Lkotlin/Function1;", "app_debug"})
public final class RiwayatActivity extends com.absensi.app.ui.BaseActivity<com.absensi.app.ui.riwayat.RiwayatViewModel> {
    private com.absensi.app.databinding.ActivityRiwayatBinding binding;
    private com.absensi.app.ui.riwayat.RiwayatAdapter adapter;
    
    public RiwayatActivity() {
        super();
    }
    
    @java.lang.Override()
    @org.jetbrains.annotations.NotNull()
    protected com.absensi.app.ui.riwayat.RiwayatViewModel createViewModel(@org.jetbrains.annotations.NotNull()
    com.absensi.app.data.repository.AbsensiRepository repository) {
        return null;
    }
    
    @java.lang.Override()
    protected void onCreate(@org.jetbrains.annotations.Nullable()
    android.os.Bundle savedInstanceState) {
    }
    
    private final void loadHistory() {
    }
    
    private final void showDatePicker(java.lang.String initial, kotlin.jvm.functions.Function1<? super java.lang.String, kotlin.Unit> onSelected) {
    }
}