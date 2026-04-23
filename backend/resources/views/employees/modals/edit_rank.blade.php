<div class="modal fade" id="modalEditRank" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Riwayat Pangkat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Pangkat</label>
                        <input type="text" name="rank" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Golongan</label>
                        <input type="text" name="grade" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Tanggal Berlaku</label>
                        <input type="date" name="effective_date" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">No. SK</label>
                        <input type="text" name="decree_number" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Update SK (PDF/Gambar)</label>
                        <input type="file" name="sk" class="form-control">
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