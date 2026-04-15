package com.absensi.app.ui

import android.os.Bundle
import androidx.appcompat.app.AppCompatActivity
import androidx.lifecycle.ViewModel
import com.absensi.app.AbsensiApp
import com.absensi.app.data.repository.AbsensiRepository

abstract class BaseActivity<VM : ViewModel> : AppCompatActivity() {

    protected lateinit var viewModel: VM

    protected val repository: AbsensiRepository
        get() = (application as AbsensiApp).repository

    protected abstract fun createViewModel(repository: AbsensiRepository): VM

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        viewModel = createViewModel(repository)
    }
}
