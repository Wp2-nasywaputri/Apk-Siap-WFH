<div class="modal fade" id="modalEditStudyAssignment" tabindex="-1">
    <div class="modal-dialog">
        <form method="post">
            @csrf
            @method('put')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Riwayat Tugas Belajar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-2">
                        <div class="col-6">
                            <label class="form-label">Tgl Mulai</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Tgl Selesai</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Instansi/Kampus</label>
                        <input type="text" name="institution_name" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jurusan</label>
                        <input type="text" name="major" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">No. SK</label>
                        <input type="text" name="decree_number" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Keterangan</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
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