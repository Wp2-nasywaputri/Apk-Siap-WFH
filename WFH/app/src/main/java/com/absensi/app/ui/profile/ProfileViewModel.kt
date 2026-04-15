package com.absensi.app.ui.profile

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.ui.BaseViewModel

data class ProfileUiState(
    val name: String = "",
    val nip: String = "",
    val position: String = "",
    val workUnit: String = ""
)

class ProfileViewModel(
    private val repository: AbsensiRepository
) : BaseViewModel() {

    private val _profile = MutableLiveData(ProfileUiState())
    val profile: LiveData<ProfileUiState> = _profile

    private val _logoutSuccess = MutableLiveData<Boolean>()
    val logoutSuccess: LiveData<Boolean> = _logoutSuccess

    private val _error = MutableLiveData<String?>()
    val error: LiveData<String?> = _error

    fun loadProfile() {
        val data = repository.getProfile()
        _profile.value = ProfileUiState(
            name = data.name.orEmpty(),
            nip = data.nip.orEmpty(),
            position = data.position.orEmpty(),
            workUnit = data.workUnit.orEmpty()
        )
    }

    fun logout() {
        launchIO {
            try {
                repository.logout()
                _logoutSuccess.postValue(true)
            } catch (e: Exception) {
                _error.postValue(e.message ?: "Gagal logout")
            }
        }
    }
}

