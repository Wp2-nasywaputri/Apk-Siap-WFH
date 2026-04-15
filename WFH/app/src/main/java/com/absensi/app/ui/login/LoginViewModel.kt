package com.absensi.app.ui.login

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.ui.BaseViewModel
import org.json.JSONObject
import retrofit2.HttpException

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

    fun login(identity: String, password: String, deviceId: String?) {
        _loading.value = true
        _error.value = null

        launchIO {
            try {
                val result = repository.login(identity, password, deviceId)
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
                val msg = if (e is HttpException) {
                    val body = e.response()?.errorBody()?.string()
                    if (!body.isNullOrEmpty()) {
                        runCatching { JSONObject(body).optString("message") }.getOrNull().takeUnless { it.isNullOrBlank() }
                            ?: "Login gagal"
                    } else {
                        "Login gagal"
                    }
                } else {
                    e.message ?: "Login gagal"
                }
                _error.postValue(msg)
            } finally {
                _loading.postValue(false)
            }
        }
    }
}
