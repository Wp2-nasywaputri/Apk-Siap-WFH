package com.absensi.app.ui.login

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.ui.BaseViewModel

class LoginViewModel(
    private val repository: AbsensiRepository
) : BaseViewModel() {

    private val _loading = MutableLiveData(false)
    val loading: LiveData<Boolean> = _loading

    private val _error = MutableLiveData<String?>()
    val error: LiveData<String?> = _error

    private val _navigateToDashboard = MutableLiveData<Boolean>()
    val navigateToDashboard: LiveData<Boolean> = _navigateToDashboard

    private val _navigateToChangePassword = MutableLiveData<Boolean>()
    val navigateToChangePassword: LiveData<Boolean> = _navigateToChangePassword

    fun login(identity: String, password: String) {
        _loading.value = true
        _error.value = null

        launchIO {
            try {
                val result = repository.login(identity, password)
                if (result.success) {
                    if (result.mustChangePassword) {
                        _navigateToChangePassword.postValue(true)
                    } else {
                        _navigateToDashboard.postValue(true)
                    }
                } else {
                    _error.postValue("Login gagal")
                }
            } catch (e: Exception) {
                _error.postValue(e.message)
            } finally {
                _loading.postValue(false)
            }
        }
    }
}
