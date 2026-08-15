<?php $title = 'Edit Buku'; ?>
<?php $this->load->view('templates/header'); ?>

<h4 class="mt-3 mb-3"><i class="bi bi-pencil-square"></i> Edit Buku</h4>

<?php if (validation_errors()): ?>
    <div class="alert alert-danger"><?= validation_errors() ?></div>
<?php endif; ?>

<div class="card p-4">
    <form action="<?= site_url('buku/update/' . $buku->id) ?>" method="post">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                <input type="text" name="judul" class="form-control" value="<?= set_value('judul', $buku->judul) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2100" value="<?= set_value('tahun_terbit', $buku->tahun_terbit) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Penulis <span class="text-danger">*</span></label>
                <input type="text" name="penulis" class="form-control" value="<?= set_value('penulis', $buku->penulis) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" value="<?= set_value('penerbit', $buku->penerbit) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" value="<?= set_value('kategori', $buku->kategori) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Stok <span class="text-danger">*</span></label>
                <input type="number" name="stok" class="form-control" min="0" value="<?= set_value('stok', $buku->stok) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Sinopsis</label>
                <textarea name="sinopsis" class="form-control" rows="4"><?= set_value('sinopsis', $buku->sinopsis) ?></textarea>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Perbarui</button>
            <a href="<?= site_url('buku') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

<?php $this->load->view('templates/footer'); ?>
