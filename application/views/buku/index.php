<?php $title = 'Daftar Buku'; ?>
<?php $this->load->view('templates/header'); ?>

<div class="d-flex justify-content-between align-items-center mt-3 mb-3 flex-wrap gap-2">
    <h4 class="mb-0"><i class="bi bi-journals"></i> Daftar Buku</h4>
    <a href="<?= site_url('buku/create') ?>" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Tambah Buku
    </a>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
<?php endif; ?>

<div class="card p-3 mb-3">
    <form action="<?= site_url('buku') ?>" method="get" class="row g-2">
        <div class="col-md-9">
            <input type="text" name="keyword" class="form-control" placeholder="Cari judul, penulis, penerbit, atau kategori..." value="<?= html_escape($keyword) ?>">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
            <?php if ($keyword !== ''): ?>
                <a href="<?= site_url('buku') ?>" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 4%">#</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th class="text-center">Tahun</th>
                    <th>Kategori</th>
                    <th class="text-center">Stok</th>
                    <th style="width: 14%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($buku_list)): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        Tidak ada data buku<?= $keyword !== '' ? ' untuk pencarian "' . html_escape($keyword) . '"' : '' ?>.
                    </td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($buku_list as $b): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= html_escape($b->judul) ?></strong></td>
                        <td><?= html_escape($b->penulis) ?></td>
                        <td><?= html_escape($b->penerbit) ?></td>
                        <td class="text-center"><?= html_escape($b->tahun_terbit) ?></td>
                        <td><span class="badge bg-secondary"><?= html_escape($b->kategori) ?></span></td>
                        <td class="text-center"><?= (int) $b->stok ?></td>
                        <td class="text-center">
                            <a href="<?= site_url('buku/edit/' . $b->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="<?= site_url('buku/delete/' . $b->id) ?>" class="btn btn-sm btn-danger"
                               title="Hapus"
                               onclick="return confirm('Yakin ingin menghapus buku \'<?= html_escape(addslashes($b->judul)) ?>\'?');">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
    <small class="text-muted">Total data: <?= $total_rows ?> buku</small>
    <div><?= $pagination ?></div>
</div>

<?php $this->load->view('templates/footer'); ?>
