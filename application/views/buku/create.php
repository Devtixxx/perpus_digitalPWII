<?php $title = 'Tambah Buku'; ?>
<?php $this->load->view('templates/header'); ?>

<h4 class="mt-3 mb-3"><i class="bi bi-plus-circle"></i> Tambah Buku</h4>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger"><?= validation_errors() ?></div>
<?php endif; ?>

<div class="card p-4">
    <form action="<?= site_url('buku/store') ?>" method="post">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                <input type="text" name="judul" class="form-control" value="<?= set_value('judul') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2100" value="<?= set_value('tahun_terbit') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Penulis <span class="text-danger">*</span></label>
                <input type="text" name="penulis" class="form-control" value="<?= set_value('penulis') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" value="<?= set_value('penerbit') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" value="<?= set_value('kategori') ?>" placeholder="cth: Fiksi, Teknologi, dll">
            </div>
            <div class="col-md-6">
                <label class="form-label">Stok <span class="text-danger">*</span></label>
                <input type="number" name="stok" class="form-control" min="0" value="<?= set_value('stok', 0) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Sinopsis</label>
                <textarea name="sinopsis" class="form-control" rows="4"><?= set_value('sinopsis') ?></textarea>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
            <a href="<?= site_url('buku') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

<?php $this->load->view('templates/footer'); ?>
