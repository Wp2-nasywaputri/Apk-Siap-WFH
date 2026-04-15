package com.absensi.app.ui.profile

import android.Manifest
import android.content.pm.PackageManager
import android.content.Context.MODE_PRIVATE
import android.location.Location
import android.os.Bundle
import android.widget.Toast
import androidx.core.app.ActivityCompat
import androidx.core.content.ContextCompat
import androidx.lifecycle.lifecycleScope
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.databinding.ActivityHomeLocationBinding
import com.absensi.app.ui.BaseActivity
import com.absensi.app.utils.GPSHelper
import okhttp3.OkHttpClient
import okhttp3.Request
import org.json.JSONArray
import org.osmdroid.config.Configuration
import org.osmdroid.tileprovider.tilesource.TileSourceFactory
import org.osmdroid.util.GeoPoint

class HomeLocationActivity : BaseActivity<HomeLocationViewModel>() {

    private lateinit var binding: ActivityHomeLocationBinding
    private lateinit var gpsHelper: GPSHelper

    override fun createViewModel(repository: AbsensiRepository): HomeLocationViewModel {
        return HomeLocationViewModel(repository)
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityHomeLocationBinding.inflate(layoutInflater)
        setContentView(binding.root)

        Configuration.getInstance().load(this, getSharedPreferences("osmdroid", MODE_PRIVATE))

        gpsHelper = GPSHelper(this)

        setupMap()

        viewModel.state.observe(this) { state ->
            val latText = state.latitude?.toString() ?: "-"
            val lngText = state.longitude?.toString() ?: "-"
            binding.textHomeLocation.text = "Lokasi rumah: $latText, $lngText"

            binding.buttonSetHome.isEnabled = !state.locked
            binding.textLockStatus.text = if (state.locked) {
                "Status: Lokasi rumah sudah dikunci. Hubungi admin untuk mengubah."
            } else {
                "Status: Belum dikunci, Anda dapat set sekali."
            }
        }

        viewModel.loading.observe(this) { loading ->
            binding.progressBar.visibility =
                if (loading == true) android.view.View.VISIBLE else android.view.View.GONE
        }

        viewModel.error.observe(this) { msg ->
            if (!msg.isNullOrEmpty()) {
                Toast.makeText(this, msg, Toast.LENGTH_SHORT).show()
            }
        }

        viewModel.success.observe(this) { ok ->
            if (ok == true) {
                Toast.makeText(this, "Lokasi rumah tersimpan", Toast.LENGTH_SHORT).show()
                finish()
            }
        }

        binding.buttonSetHome.setOnClickListener {
            setHomeFromMapCenter()
        }

        binding.buttonSearch.setOnClickListener {
            val query = binding.editSearch.text.toString().trim()
            if (query.isNotEmpty()) {
                searchLocation(query)
            }
        }

        binding.buttonMyLocation.setOnClickListener {
            requestLocationAndSetHome()
        }

        viewModel.loadHomeLocation()
    }

    private fun setupMap() {
        val map = binding.mapView
        map.setTileSource(TileSourceFactory.MAPNIK)
        map.setMultiTouchControls(true)
        val controller = map.controller
        controller.setZoom(5.0)
        controller.setCenter(GeoPoint(-2.5, 117.0))

        lifecycleScope.launchWhenStarted {
            val loc: Location? = runCatching { gpsHelper.getLastKnownLocation() }.getOrNull()
            loc?.let {
                controller.setZoom(16.0)
                controller.setCenter(GeoPoint(it.latitude, it.longitude))
            }
        }
    }

    private fun setHomeFromMapCenter() {
        val center = binding.mapView.mapCenter
        val geo = center as GeoPoint
        val loc = Location("manual").apply {
            latitude = geo.latitude
            longitude = geo.longitude
        }
        viewModel.setHomeLocation(loc)
    }

    private fun searchLocation(query: String) {
        Thread {
            try {
                val client = OkHttpClient()
                val url = "https://nominatim.openstreetmap.org/search?format=json&limit=1&q=" + java.net.URLEncoder.encode(
                    query,
                    "UTF-8"
                )
                val request = Request.Builder()
                    .url(url)
                    .header("User-Agent", "absensi-wfh-app")
                    .build()
                val response = client.newCall(request).execute()
                val body = response.body?.string()
                if (!response.isSuccessful || body.isNullOrEmpty()) {
                    runOnUiThread {
                        Toast.makeText(this, "Lokasi tidak ditemukan", Toast.LENGTH_SHORT).show()
                    }
                    return@Thread
                }
                val arr = JSONArray(body)
                if (arr.length() == 0) {
                    runOnUiThread {
                        Toast.makeText(this, "Lokasi tidak ditemukan", Toast.LENGTH_SHORT).show()
                    }
                    return@Thread
                }
                val obj = arr.getJSONObject(0)
                val lat = obj.getString("lat").toDouble()
                val lon = obj.getString("lon").toDouble()
                runOnUiThread {
                    val controller = binding.mapView.controller
                    controller.setZoom(17.0)
                    controller.setCenter(GeoPoint(lat, lon))
                }
            } catch (_: Exception) {
                runOnUiThread {
                    Toast.makeText(this, "Gagal mencari lokasi", Toast.LENGTH_SHORT).show()
                }
            }
        }.start()
    }

    private fun requestLocationAndSetHome() {
        if (ContextCompat.checkSelfPermission(
                this,
                Manifest.permission.ACCESS_FINE_LOCATION
            ) != PackageManager.PERMISSION_GRANTED
        ) {
            ActivityCompat.requestPermissions(
                this,
                arrayOf(Manifest.permission.ACCESS_FINE_LOCATION),
                REQ_LOCATION_HOME
            )
        } else {
            captureLocation()
        }
    }

    override fun onRequestPermissionsResult(
        requestCode: Int,
        permissions: Array<out String>,
        grantResults: IntArray
    ) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults)
        if (requestCode == REQ_LOCATION_HOME) {
            if (grantResults.all { it == PackageManager.PERMISSION_GRANTED }) {
                captureLocation()
            } else {
                Toast.makeText(this, "Izin lokasi diperlukan", Toast.LENGTH_SHORT).show()
            }
        }
    }

    private fun captureLocation() {
        lifecycleScope.launchWhenStarted {
            val loc: Location? = runCatching { gpsHelper.getLastKnownLocation() }.getOrNull()
            if (loc == null) {
                Toast.makeText(this@HomeLocationActivity, "Tidak bisa mendapatkan lokasi. Aktifkan GPS.", Toast.LENGTH_SHORT).show()
            } else if (gpsHelper.isMock(loc)) {
                Toast.makeText(this@HomeLocationActivity, "GPS palsu terdeteksi. Matikan aplikasi fake GPS terlebih dahulu.", Toast.LENGTH_LONG).show()
            } else {
                val controller = binding.mapView.controller
                controller.setZoom(16.0)
                controller.setCenter(GeoPoint(loc.latitude, loc.longitude))
            }
        }
    }

    companion object {
        private const val REQ_LOCATION_HOME = 4001
    }
}
