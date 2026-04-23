<div class="modal fade" id="modalEditTraining" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Riwayat Diklat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Nama Diklat</label>
                        <input type="text" name="training_name" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Penyelenggara</label>
                        <input type="text" name="organizer" class="form-control">
                    </div>
                    <div class="row mb-2">
                        <div class="col-6">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Update Sertifikat (PDF/Gambar)</label>
                        <input type="file" name="sertifikat" class="form-control">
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