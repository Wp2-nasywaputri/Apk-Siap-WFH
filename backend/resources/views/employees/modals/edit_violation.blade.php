<div class="modal fade" id="modalEditViolation" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Riwayat Pelanggaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Jenis Pelanggaran</label>
                        <input type="text" name="violation_type" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="date" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Sanksi</label>
                        <input type="text" name="sanction" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Update Bukti (PDF/Gambar)</label>
                        <input type="file" name="bukti" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>