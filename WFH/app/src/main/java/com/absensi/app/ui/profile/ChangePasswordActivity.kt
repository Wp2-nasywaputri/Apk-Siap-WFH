package com.absensi.app.ui.profile

import android.os.Bundle
import android.widget.Toast
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.databinding.ActivityChangePasswordBinding
import com.absensi.app.ui.BaseActivity

class ChangePasswordActivity : BaseActivity<ChangePasswordViewModel>() {

    private lateinit var binding: ActivityChangePasswordBinding

    override fun createViewModel(repository: AbsensiRepository): ChangePasswordViewModel {
        return ChangePasswordViewModel(repository)
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityChangePasswordBinding.inflate(layoutInflater)
        setContentView(binding.root)

        binding.buttonSubmit.setOnClickListener {
            val oldPassword = binding.editOldPassword.text.toString()
            val newPassword = binding.editNewPassword.text.toString()
            val confirmPassword = binding.editConfirmPassword.text.toString()

            if (oldPassword.isEmpty() || newPassword.isEmpty() || confirmPassword.isEmpty()) {
                Toast.makeText(this, "Semua field harus diisi", Toast.LENGTH_SHORT).show()
                return@setOnClickListener
            }

            if (newPassword != confirmPassword) {
                Toast.makeText(this, "Konfirmasi password tidak sama", Toast.LENGTH_SHORT).show()
                return@setOnClickListener
            }

            if (newPassword.length < 6) {
                Toast.makeText(this, "Password baru minimal 6 karakter", Toast.LENGTH_SHORT).show()
                return@setOnClickListener
            }

            viewModel.changePassword(oldPassword, newPassword)
        }

        viewModel.success.observe(this) { ok ->
            if (ok == true) {
                Toast.makeText(this, "Password berhasil diubah", Toast.LENGTH_SHORT).show()
                finish()
            }
        }

        viewModel.error.observe(this) { msg ->
            if (!msg.isNullOrEmpty()) {
                Toast.makeText(this, msg, Toast.LENGTH_SHORT).show()
            }
        }
    }
}
