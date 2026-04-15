package com.absensi.app.ui.profile

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.ui.BaseViewModel

class ChangePasswordViewModel(
    private val repository: AbsensiRepository
) : BaseViewModel() {

    private val _loading = MutableLiveData(false)
    val loading: LiveData<Boolean> = _loading

    private val _error = MutableLiveData<String?>()
    val error: LiveData<String?> = _error

    private val _success = MutableLiveData<Boolean>()
    val success: LiveData<Boolean> = _success

    fun changePassword(oldPassword: String, newPassword: String) {
        _loading.value = true
        _error.value = null

        launchIO {
            try {
                val ok = repository.changePassword(oldPassword, newPassword)
                if (ok) {
                    _success.postValue(true)
                } else {
                    _error.postValue("Gagal mengubah password")
                }
            } catch (e: Exception) {
                _error.postValue(e.message)
            } finally {
                _loading.postValue(false)
            }
        }
    }
}

