package com.absensi.app.ui.dashboard

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.ui.BaseViewModel
import com.absensi.app.utils.DebugState
import com.absensi.app.utils.DebugStore

class DashboardViewModel(
    private val repository: AbsensiRepository
) : BaseViewModel() {

    private val _debugState = MutableLiveData<DebugState>()
    val debugState: LiveData<DebugState> = _debugState

    fun refreshDebug() {
        _debugState.value = DebugStore.getState()
    }
}
