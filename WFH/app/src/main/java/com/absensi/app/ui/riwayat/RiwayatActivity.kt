package com.absensi.app.ui.riwayat

import android.app.DatePickerDialog
import android.os.Bundle
import android.widget.Toast
import androidx.recyclerview.widget.LinearLayoutManager
import androidx.swiperefreshlayout.widget.SwipeRefreshLayout
import com.absensi.app.data.repository.AbsensiRepository
import com.absensi.app.databinding.ActivityRiwayatBinding
import com.absensi.app.ui.BaseActivity
import java.text.SimpleDateFormat
import java.util.Calendar
import java.util.Locale

class RiwayatActivity : BaseActivity<RiwayatViewModel>() {

    private lateinit var binding: ActivityRiwayatBinding
    private lateinit var adapter: RiwayatAdapter

    override fun createViewModel(repository: AbsensiRepository): RiwayatViewModel {
        return RiwayatViewModel(repository)
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityRiwayatBinding.inflate(layoutInflater)
        setContentView(binding.root)

        adapter = RiwayatAdapter()
        binding.recyclerView.layoutManager = LinearLayoutManager(this)
        binding.recyclerView.adapter = adapter

        val today = Calendar.getInstance()
        val sdf = SimpleDateFormat("yyyy-MM-dd", Locale.getDefault())
        val endDate = sdf.format(today.time)
        today.set(Calendar.DAY_OF_MONTH, 1)
        val startDate = sdf.format(today.time)

        binding.editStartDate.setText(startDate)
        binding.editEndDate.setText(endDate)

        binding.editStartDate.setOnClickListener {
            showDatePicker(binding.editStartDate.text.toString()) { selected ->
                binding.editStartDate.setText(selected)
            }
        }

        binding.editEndDate.setOnClickListener {
            showDatePicker(binding.editEndDate.text.toString()) { selected ->
                binding.editEndDate.setText(selected)
            }
        }

        binding.buttonFilter.setOnClickListener {
            loadHistory()
        }

        binding.swipeRefresh.setOnRefreshListener(SwipeRefreshLayout.OnRefreshListener {
            loadHistory()
        })

        viewModel.items.observe(this) { list ->
            adapter.submitList(list)
            binding.swipeRefresh.isRefreshing = false
        }

        viewModel.loading.observe(this) { loading ->
            binding.swipeRefresh.isRefreshing = loading == true
        }

        viewModel.error.observe(this) { msg ->
            if (!msg.isNullOrEmpty()) {
                Toast.makeText(this, msg, Toast.LENGTH_SHORT).show()
            }
        }

        loadHistory()
    }

    private fun loadHistory() {
        val start = binding.editStartDate.text.toString()
        val end = binding.editEndDate.text.toString()

        if (start.isEmpty() || end.isEmpty()) {
            Toast.makeText(this, "Isi rentang tanggal terlebih dahulu", Toast.LENGTH_SHORT).show()
            binding.swipeRefresh.isRefreshing = false
            return
        }

        viewModel.loadHistory(start, end)
    }

    private fun showDatePicker(initial: String, onSelected: (String) -> Unit) {
        val cal = Calendar.getInstance()
        if (initial.isNotEmpty()) {
            runCatching {
                val sdf = SimpleDateFormat("yyyy-MM-dd", Locale.getDefault())
                cal.time = sdf.parse(initial)!!
            }
        }

        val year = cal.get(Calendar.YEAR)
        val month = cal.get(Calendar.MONTH)
        val day = cal.get(Calendar.DAY_OF_MONTH)

        DatePickerDialog(this, { _, y, m, d ->
            val pickedCal = Calendar.getInstance()
            pickedCal.set(y, m, d)
            val sdf = SimpleDateFormat("yyyy-MM-dd", Locale.getDefault())
            onSelected(sdf.format(pickedCal.time))
        }, year, month, day).show()
    }
}
