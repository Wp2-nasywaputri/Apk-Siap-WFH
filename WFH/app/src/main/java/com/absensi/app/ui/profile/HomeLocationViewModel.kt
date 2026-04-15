package com.absensi.app.ui.profile

import android.location.Location
import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.ui.BaseViewModel

data class HomeLocationUiState(
    val latitude: Double? = null,
    val longitude: Double? = null,
    val locked: Boolean = false
)

class HomeLocationViewModel(
    private val repository: AbsensiRepository
) : BaseViewModel() {

    private val _state = MutableLiveData(HomeLocationUiState())
    val state: LiveData<HomeLocationUiState> = _state

    private val _loading = MutableLiveData(false)
    val loading: LiveData<Boolean> = _loading

    private val _error = MutableLiveData<String?>()
    val error: LiveData<String?> = _error

    private val _success = MutableLiveData<Boolean>()
    val success: LiveData<Boolean> = _success

    fun loadHomeLocation() {
        _loading.value = true
        _error.value = null

        launchIO {
            try {
                val res = repository.getHomeLocation()
                _state.postValue(
                    HomeLocationUiState(
                        latitude = res.latitude,
                        longitude = res.longitude,
                        locked = res.locked
                    )
                )
            } catch (e: Exception) {
                _error.postValue(e.message)
            } finally {
                _loading.postValue(false)
            }
        }
    }

    fun setHomeLocation(location: Location) {
        val current = _state.value
        if (current?.locked == true) {
            _error.value = "Lokasi rumah sudah dikunci. Hubungi admin."
            return
        }

        _loading.value = true
        _error.value = null

        val lat = location.latitude
        val lng = location.longitude

        launchIO {
            try {
                val ok = repository.setHomeLocation(lat, lng)
                if (ok) {
                    _success.postValue(true)
                    _state.postValue(
                        HomeLocationUiState(
                            latitude = lat,
                            longitude = lng,
                            locked = true
                        )
                    )
                } else {
                    _error.postValue("Gagal menyimpan lokasi rumah")
                }
            } catch (e: Exception) {
                _error.postValue(e.message ?: "Gagal menyimpan lokasi rumah")
            } finally {
                _loading.postValue(false)
            }
        }
    }
}

