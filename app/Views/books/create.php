<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="row">
    <div class="col-10">
        <h1 class="mb-4">Tambah Buku</h1>
    </div>

    <div class="col-2">
        <a href="<?= base_url('buku') ?>" class="btn btn-info btn-lg">Lihat Data</a>
    </div>

    <div class="col-12">
        <form action="<?= base_url('buku/save') ?>" method="post">

            <div class="mb-3">
                <label class="form-label">titlle</label>
                <input type="text" class="form-control" name="titlle" required>
            </div>

            <div class="mb-3">
                <label class="form-label">author</label>
                <input type="text" class="form-control" name="author" required>
            </div>

            <div class="mb-3">
                <label class="form-label">publisher</label>
                <input type="text" class="form-control" name="publisher" required>
            </div>

            <div class="mb-3">
                <label class="form-label">year</label>
                <input type="year" class="form-control" name="year" required>
            </div>

            <button type="reset" class="btn btn-secondary">Reset</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>