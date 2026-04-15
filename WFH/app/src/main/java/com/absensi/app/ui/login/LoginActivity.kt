package com.absensi.app.ui.login

import android.content.Intent
import android.os.Bundle
import android.widget.Toast
import com.absensi.app.databinding.ActivityLoginBinding
import com.absensi.app.ui.BaseActivity
import com.absensi.app.ui.dashboard.DashboardActivity
import com.absensi.app.ui.profile.ChangePasswordActivity

class LoginActivity : BaseActivity<LoginViewModel>() {

    private lateinit var binding: ActivityLoginBinding

    override val viewModelClass: Class<LoginViewModel>
        get() = LoginViewModel::class.java

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityLoginBinding.inflate(layoutInflater)
        setContentView(binding.root)

        val repo = repository
        viewModel = LoginViewModel(repo)

        binding.buttonLogin.setOnClickListener {
            val identity = binding.editIdentity.text.toString().trim()
            val password = binding.editPassword.text.toString()

            if (identity.isEmpty() || password.isEmpty()) {
                Toast.makeText(this, "Isi username dan password", Toast.LENGTH_SHORT).show()
                return@setOnClickListener
            }

            viewModel.login(identity, password)
        }

        viewModel.navigateToDashboard.observe(this) { go ->
            if (go == true) {
                startActivity(Intent(this, DashboardActivity::class.java))
                finish()
            }
        }

        viewModel.navigateToChangePassword.observe(this) { go ->
            if (go == true) {
                startActivity(Intent(this, ChangePasswordActivity::class.java))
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
