<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $errors = session('errors') ?? []; ?>

<h1><?= esc($title) ?></h1>

<div class="card">
<?= form_open_multipart($aksi, ['class' => 'form']) ?>

    <label>Kode part</label>
    <input type="text" name="kode_part"
           value="<?= old('kode_part', esc($part['kode_part'] ?? '')) ?>">
    <?php if (isset($errors['kode_part'])): ?>
        <small class="error"><?= esc($errors['kode_part']) ?></small>
    <?php endif ?>

    <label>Nama part</label>
    <input type="text" name="nama_part"
           value="<?= old('nama_part', esc($part['nama_part'] ?? '')) ?>">
    <?php if (isset($errors['nama_part'])): ?>
        <small class="error"><?= esc($errors['nama_part']) ?></small>
    <?php endif ?>

    <label>Kategori</label>
    <select name="kategori_id">
        <option value="">-- Pilih kategori --</option>
        <?php foreach ($kategori as $k): ?>
            <option value="<?= $k['id'] ?>"
                <?= old('kategori_id', $part['kategori_id'] ?? '') == $k['id']
                    ? 'selected' : '' ?>>
                <?= esc($k['nama_kategori']) ?>
            </option>
        <?php endforeach ?>
    </select>
    <?php if (isset($errors['kategori_id'])): ?>
        <small class="error"><?= esc($errors['kategori_id']) ?></small>
    <?php endif ?>

    <label>Harga</label>
    <input type="text" name="harga"
           value="<?= old('harga', esc($part['harga'] ?? '')) ?>">
    <?php if (isset($errors['harga'])): ?>
        <small class="error"><?= esc($errors['harga']) ?></small>
    <?php endif ?>

    <label>Stok</label>
    <input type="text" name="stok"
           value="<?= old('stok', esc($part['stok'] ?? '')) ?>">
    <?php if (isset($errors['stok'])): ?>
        <small class="error"><?= esc($errors['stok']) ?></small>
    <?php endif ?>

    <label>Foto (JPG/PNG, maks 1 MB, opsional)</label>
    <?php if (! empty($part['foto'])): ?>
        <p>
            <img class="thumb" alt=""
                 src="<?= base_url('uploads/suku_cadang/' . $part['foto']) ?>">
            <span class="muted">Foto saat ini. Pilih file baru jika ingin mengganti.</span>
        </p>
    <?php endif ?>
    <input type="file" name="foto">
    <?php if (isset($errors['foto'])): ?>
        <small class="error"><?= esc($errors['foto']) ?></small>
    <?php endif ?>

    <p>
        <button type="submit">Simpan</button>
        <a class="btn btn-light" href="<?= site_url('suku-cadang') ?>">Batal</a>
    </p>

<?= form_close() ?>
</div>

<?= $this->endSection() ?>
