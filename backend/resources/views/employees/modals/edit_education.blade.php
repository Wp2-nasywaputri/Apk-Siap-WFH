<div class="modal fade" id="modalEditEducation" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Riwayat Pendidikan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label">Jenjang</label>
                        <input type="text" name="level" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Instansi</label>
                        <input type="text" name="institution_name" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Jurusan</label>
                        <input type="text" name="major" class="form-control">
                    </div>
                    <div class="row mb-2">
                        <div class="col-6">
                            <label class="form-label">Tahun Masuk</label>
                            <input type="number" name="year_start" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Tahun Lulus</label>
                            <input type="number" name="year_end" class="form-control">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">IPK</label>
                        <input type="text" name="gpa" class="form-control">
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_last" value="1" id="editIsLastCheck">
                        <label class="form-check-label" for="editIsLastCheck">
                            Pendidikan Terakhir
                        </label>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Update Ijazah (PDF/Gambar)</label>
                        <input type="file" name="ijazah" class="form-control">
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