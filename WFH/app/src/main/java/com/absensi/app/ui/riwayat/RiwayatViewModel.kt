package com.absensi.app.ui.riwayat

import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import com.absensi.app.data.model.AttendanceResponse
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.ui.BaseViewModel

data class RiwayatItem(
    val date: String,
    val checkIn: String?,
    val checkOut: String?,
    val status: String
)

class RiwayatViewModel(
    private val repository: AbsensiRepository
) : BaseViewModel() {

    private val _loading = MutableLiveData(false)
    val loading: LiveData<Boolean> = _loading

    private val _error = MutableLiveData<String?>()
    val error: LiveData<String?> = _error

    private val _items = MutableLiveData<List<RiwayatItem>>(emptyList())
    val items: LiveData<List<RiwayatItem>> = _items

    fun loadHistory(startDate: String, endDate: String) {
        _loading.value = true
        _error.value = null

        launchIO {
            try {
                val result = repository.getAttendanceHistory(startDate, endDate)
                val mapped = result.map { it.toItem() }
                _items.postValue(mapped)
            } catch (e: Exception) {
                _error.postValue(e.message ?: "Gagal memuat riwayat")
            } finally {
                _loading.postValue(false)
            }
        }
    }
}

private fun AttendanceResponse.toItem(): RiwayatItem {
    val effectiveStatus = status ?: run {
        if (checkIn == null && checkOut == null) {
            "ALPA"
        } else {
            "HADIR"
        }
    }
    return RiwayatItem(
        date = date,
        checkIn = checkIn,
        checkOut = checkOut,
        status = effectiveStatus
    )
}

