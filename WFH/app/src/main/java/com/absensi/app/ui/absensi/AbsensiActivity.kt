package com.absensi.app.ui.absensi

import android.Manifest
import android.app.Activity
import android.content.Intent
import android.content.pm.PackageManager
import android.location.Location
import android.net.Uri
import android.os.Bundle
import android.provider.MediaStore
import android.widget.Toast
import androidx.core.app.ActivityCompat
import androidx.core.content.ContextCompat
import androidx.core.content.FileProvider
import com.absensi.app.databinding.ActivityAbsensiBinding
import com.absensi.app.ui.BaseActivity
import com.absensi.app.utils.GPSHelper
import java.io.File

class AbsensiActivity : BaseActivity<AbsensiViewModel>() {

    private lateinit var binding: ActivityAbsensiBinding
    private lateinit var gpsHelper: GPSHelper

    override val viewModelClass: Class<AbsensiViewModel>
        get() = AbsensiViewModel::class.java

    private var tempPhotoFile: File? = null

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityAbsensiBinding.inflate(layoutInflater)
        setContentView(binding.root)

        gpsHelper = GPSHelper(this)
        val repo = repository
        viewModel = AbsensiViewModel(repo)

        binding.buttonAbsenMasuk.setOnClickListener {
            requestPermissionsAndCapture()
        }

        binding.buttonAbsenPulang.setOnClickListener {
            requestLocationOnlyAndAbsenPulang()
        }

        viewModel.loading.observe(this) { loading ->
            binding.progressBar.visibility = if (loading == true) android.view.View.VISIBLE else android.view.View.GONE
        }

        viewModel.error.observe(this) { msg ->
            if (!msg.isNullOrEmpty()) {
                Toast.makeText(this, msg, Toast.LENGTH_SHORT).show()
            }
        }

        viewModel.successMessage.observe(this) { msg ->
            if (!msg.isNullOrEmpty()) {
                Toast.makeText(this, msg, Toast.LENGTH_SHORT).show()
            }
        }
    }

    private fun requestPermissionsAndCapture() {
        val needed = mutableListOf<String>()
        if (!hasPermission(Manifest.permission.CAMERA)) {
            needed.add(Manifest.permission.CAMERA)
        }
        if (!hasPermission(Manifest.permission.ACCESS_FINE_LOCATION)) {
            needed.add(Manifest.permission.ACCESS_FINE_LOCATION)
        }

        if (needed.isNotEmpty()) {
            ActivityCompat.requestPermissions(this, needed.toTypedArray(), REQ_PERMISSIONS_MASUK)
        } else {
            openCamera()
        }
    }

    private fun requestLocationOnlyAndAbsenPulang() {
        if (!hasPermission(Manifest.permission.ACCESS_FINE_LOCATION)) {
            ActivityCompat.requestPermissions(
                this,
                arrayOf(Manifest.permission.ACCESS_FINE_LOCATION),
                REQ_PERMISSIONS_PULANG
            )
        } else {
            absenPulangWithLocation()
        }
    }

    private fun hasPermission(permission: String): Boolean {
        return ContextCompat.checkSelfPermission(this, permission) == PackageManager.PERMISSION_GRANTED
    }

    private fun openCamera() {
        val intent = Intent(MediaStore.ACTION_IMAGE_CAPTURE)
        if (intent.resolveActivity(packageManager) == null) {
            Toast.makeText(this, "Kamera tidak tersedia", Toast.LENGTH_SHORT).show()
            return
        }

        val photoFile = File.createTempFile("absen_masuk_", ".jpg", cacheDir)
        tempPhotoFile = photoFile

        val uri: Uri = FileProvider.getUriForFile(
            this,
            "${packageName}.fileprovider",
            photoFile
        )
        intent.putExtra(MediaStore.EXTRA_OUTPUT, uri)
        startActivityForResult(intent, REQ_CAMERA_MASUK)
    }

    override fun onRequestPermissionsResult(
        requestCode: Int,
        permissions: Array<out String>,
        grantResults: IntArray
    ) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults)
        if (requestCode == REQ_PERMISSIONS_MASUK) {
            if (grantResults.all { it == PackageManager.PERMISSION_GRANTED }) {
                openCamera()
            } else {
                Toast.makeText(this, "Izin kamera dan lokasi diperlukan", Toast.LENGTH_SHORT).show()
            }
        } else if (requestCode == REQ_PERMISSIONS_PULANG) {
            if (grantResults.all { it == PackageManager.PERMISSION_GRANTED }) {
                absenPulangWithLocation()
            } else {
                Toast.makeText(this, "Izin lokasi diperlukan", Toast.LENGTH_SHORT).show()
            }
        }
    }

    override fun onActivityResult(requestCode: Int, resultCode: Int, data: Intent?) {
        super.onActivityResult(requestCode, resultCode, data)
        if (requestCode == REQ_CAMERA_MASUK && resultCode == Activity.RESULT_OK) {
            val file = tempPhotoFile
            if (file == null || !file.exists()) {
                Toast.makeText(this, "Foto tidak tersedia", Toast.LENGTH_SHORT).show()
                return
            }
            captureLocationAndAbsenMasuk(file)
        }
    }

    private fun captureLocationAndAbsenMasuk(photoFile: File) {
        launchLocation { location ->
            if (location == null) {
                Toast.makeText(this, "Tidak bisa mendapatkan lokasi. Aktifkan GPS.", Toast.LENGTH_SHORT).show()
                return@launchLocation
            }
            viewModel.absenMasuk(photoFile, location)
        }
    }

    private fun absenPulangWithLocation() {
        launchLocation { location ->
            if (location == null) {
                Toast.makeText(this, "Tidak bisa mendapatkan lokasi. Aktifkan GPS.", Toast.LENGTH_SHORT).show()
                return@launchLocation
            }
            viewModel.absenPulang(location)
        }
    }

    private fun launchLocation(onLocation: (Location?) -> Unit) {
        // Simple wrapper: use coroutine from BaseViewModel? Here we just use GPSHelper with callback through coroutine
        // For now, run blocking on IO via thread since we don't have lifecycleScope here in BaseActivity.
        Thread {
            val loc = runCatching { gpsHelper.getLastKnownLocation() }.getOrNull()
            runOnUiThread {
                onLocation(loc)
            }
        }.start()
    }

    companion object {
        private const val REQ_PERMISSIONS_MASUK = 2001
        private const val REQ_PERMISSIONS_PULANG = 2002
        private const val REQ_CAMERA_MASUK = 3001
    }
}

