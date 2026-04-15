package com.absensi.app.ui.riwayat

import android.view.LayoutInflater
import android.view.ViewGroup
import androidx.recyclerview.widget.RecyclerView
import com.absensi.app.databinding.ItemRiwayatBinding

class RiwayatAdapter(
    private var items: List<RiwayatItem> = emptyList()
) : RecyclerView.Adapter<RiwayatAdapter.ViewHolder>() {

    class ViewHolder(val binding: ItemRiwayatBinding) : RecyclerView.ViewHolder(binding.root)

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): ViewHolder {
        val inflater = LayoutInflater.from(parent.context)
        val binding = ItemRiwayatBinding.inflate(inflater, parent, false)
        return ViewHolder(binding)
    }

    override fun getItemCount(): Int = items.size

    override fun onBindViewHolder(holder: ViewHolder, position: Int) {
        val item = items[position]
        holder.binding.textTanggal.text = item.date
        holder.binding.textMasuk.text = item.checkIn ?: "-"
        holder.binding.textPulang.text = item.checkOut ?: "-"
        holder.binding.textStatus.text = item.status
    }

    fun submitList(newItems: List<RiwayatItem>) {
        items = newItems
        notifyDataSetChanged()
    }
}

