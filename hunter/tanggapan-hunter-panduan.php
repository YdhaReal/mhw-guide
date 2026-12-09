<h4 class="fw-bold text-warning mb-3">
    <i class="bi bi-chat-square-text me-2"></i>Tanggapan Hunter
</h4>

<div class="card bg-dark text-white border-secondary shadow-sm" style="border-top: 3px solid #c59b27 !important;">
    <div class="card-body">
        <form action="proses-tanggapan-panduan.php" method="POST">
            <input type="hidden" name="panduan_id" value="<?= (int) ($detail['id'] ?? $id ?? 0); ?>">

            <div class="mb-3">
                <label for="tanggapan" class="form-label text-light">Tanggapan</label>
                <textarea
                    name="tanggapan"
                    id="tanggapan"
                    class="form-control bg-dark text-white border-secondary"
                    rows="3"
                    placeholder="Tulis tanggapan hunter..."
                    required
                ></textarea>
            </div>

            <button type="submit" name="kirim_tanggapan" class="btn btn-warning text-dark fw-semibold">
                <i class="bi bi-send me-1"></i> Kirim Tanggapan
            </button>
        </form>
    </div>
</div>