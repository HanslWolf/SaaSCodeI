<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Nueva categoría</h3>
  <a href="<?= base_url('microempresa/categorias') ?>" class="btn btn-light">Volver</a>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= base_url('microempresa/categorias') ?>">
      <?= csrf_field() ?>

      <div class="form-group">
        <label>Nombre</label>
        <input class="form-control" name="nombre" required value="<?= esc(old('nombre') ?? '') ?>">
      </div>

      <button class="btn btn-primary" type="submit">
        <i class="mdi mdi-content-save"></i> Guardar
      </button>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
