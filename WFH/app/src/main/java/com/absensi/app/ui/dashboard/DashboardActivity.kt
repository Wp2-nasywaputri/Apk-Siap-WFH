package com.absensi.app.ui.dashboard

import android.content.Intent
import android.os.Build
import android.os.Bundle
import android.widget.Toast
import androidx.core.content.ContextCompat
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.databinding.ActivityDashboardBinding
import com.absensi.app.service.LocationService
import com.absensi.app.ui.BaseActivity
import com.absensi.app.ui.absensi.AbsensiActivity
import com.absensi.app.ui.dashboard.DashboardViewModel
import com.absensi.app.ui.profile.ProfileActivity
import com.absensi.app.ui.riwayat.RiwayatActivity

class DashboardActivity : BaseActivity<DashboardViewModel>() {

    private lateinit var binding: ActivityDashboardBinding

    override fun createViewModel(repository: AbsensiRepository): DashboardViewModel {
        return DashboardViewModel(repository)
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityDashboardBinding.inflate(layoutInflater)
        setContentView(binding.root)

        binding.buttonAbsensi.setOnClickListener {
            startActivity(Intent(this, AbsensiActivity::class.java))
        }

        binding.buttonRiwayat.setOnClickListener {
            startActivity(Intent(this, RiwayatActivity::class.java))
        }

        binding.buttonProfile.setOnClickListener {
            startActivity(Intent(this, ProfileActivity::class.java))
        }

        binding.buttonStartTracking.setOnClickListener {
            startLocationService()
            viewModel.refreshDebug()
            Toast.makeText(this, "Tracking WFH dimulai", Toast.LENGTH_SHORT).show()
        }

        binding.buttonStopTracking.setOnClickListener {
            stopService(Intent(this, LocationService::class.java))
            viewModel.refreshDebug()
            Toast.makeText(this, "Tracking WFH dihentikan", Toast.LENGTH_SHORT).show()
        }

        binding.buttonRefreshDebug.setOnClickListener {
            viewModel.refreshDebug()
            Toast.makeText(this, "Debug di-refresh", Toast.LENGTH_SHORT).show()
        }

        viewModel.debugState.observe(this) { state ->
            if (state == null) return@observe
            binding.textTrackingStatus.text =
                "Status tracking: " + if (state.trackingActive) "Aktif" else "Tidak aktif"

            val gpsText = if (state.lastLatitude != null && state.lastLongitude != null && state.lastTimestamp != null) {
                "Last GPS: ${state.lastLatitude}, ${state.lastLongitude} @ ${state.lastTimestamp}"
            } else {
                "Last GPS: -"
            }
            binding.textLastGps.text = gpsText

            val intervalText = if (state.lastIntervalMillis != null && state.lastIntervalMillis > 0) {
                val minutes = state.lastIntervalMillis / 60000
                "Interval: ${minutes} menit"
            } else {
                "Interval: -"
            }
            binding.textInterval.text = intervalText

            val attendanceText = state.lastAttendanceEvent ?: "-"
            binding.textLastAttendance.text = "Last Absen: $attendanceText"

            val errorText = state.lastError ?: "-"
            binding.textLastError.text = "Last Error: $errorText"
        }

        viewModel.refreshDebug()
    }

    private fun startLocationService() {
        val intent = Intent(this, LocationService::class.java)
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            ContextCompat.startForegroundService(this, intent)
        } else {
            startService(intent)
        }
    }
}
