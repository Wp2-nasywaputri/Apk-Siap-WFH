package com.absensi.app.ui.profile

import android.content.Intent
import android.os.Bundle
import android.widget.Toast
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.databinding.ActivityProfileBinding
import com.absensi.app.ui.BaseActivity
import com.absensi.app.ui.login.LoginActivity
import com.absensi.app.ui.profile.HomeLocationActivity

class ProfileActivity : BaseActivity<ProfileViewModel>() {

    private lateinit var binding: ActivityProfileBinding

    override fun createViewModel(repository: AbsensiRepository): ProfileViewModel {
        return ProfileViewModel(repository)
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityProfileBinding.inflate(layoutInflater)
        setContentView(binding.root)

        viewModel.profile.observe(this) { state ->
            binding.textNameValue.text = state.name
            binding.textNipValue.text = state.nip
            binding.textPositionValue.text = state.position
            binding.textWorkUnitValue.text = state.workUnit
        }

        viewModel.logoutSuccess.observe(this) { ok ->
            if (ok == true) {
                val intent = Intent(this, LoginActivity::class.java).apply {
                    flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
                }
                startActivity(intent)
            }
        }

        viewModel.error.observe(this) { msg ->
            if (!msg.isNullOrEmpty()) {
                Toast.makeText(this, msg, Toast.LENGTH_SHORT).show()
            }
        }

        binding.buttonHomeLocation.setOnClickListener {
            startActivity(Intent(this, HomeLocationActivity::class.java))
        }

        binding.buttonLogout.setOnClickListener {
            viewModel.logout()
        }

        viewModel.loadProfile()
    }
}
