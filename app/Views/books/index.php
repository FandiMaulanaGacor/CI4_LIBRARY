<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-10">
            <h1 class="mb-4">Daftar buku</h1>
        </div>

        <div class="col-2 text-end">
            <a href="<?= base_url('buku/create') ?>" class="btn btn-success">
                Tambah Data
            </a>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Titlle</th>
                <th>author</th>
                <th>publisher</th>
                <th>year</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $buku) : ?>
                <tr>
                    <td><?= $buku['id']; ?></td>
                    <td><?= $buku['titlle']; ?></td>
                    <td><?= $buku['author']; ?></td>
                    <td><?= $buku['publisher']; ?></td>
                    <td><?= $buku['year']; ?></td>
                    <td>
                        <a href="<?= base_url('buku/edit/' . $buku['id']) ?>" class="btn btn-primary btn-sm">
                            Edit
                        </a>
                        <a href="<?= base_url('buku/delete/' . $buku['id']) ?>"
                           onclick="return confirm('Yakin hapus data?')"
                           class="btn btn-danger btn-sm">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection(); ?>