<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Editar cliente</h3>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= base_url('microempresa/clientes/'.$cliente['id'].'/update') ?>">
      <?= csrf_field() ?>

      <div class="row">
        <div class="col-md-6 form-group">
          <label>Nombre *</label>
          <input class="form-control" name="nombre" required value="<?= esc(old('nombre') ?? $cliente['nombre']) ?>">
        </div>

        <div class="col-md-6 form-group">
          <label>NIT/CI</label>
          <input class="form-control" name="nit_ci" value="<?= esc(old('nit_ci') ?? ($cliente['nit_ci'] ?? '')) ?>">
        </div>

        <div class="col-md-6 form-group">
          <label>Teléfono</label>
          <input class="form-control" name="telefono" value="<?= esc(old('telefono') ?? ($cliente['telefono'] ?? '')) ?>">
        </div>

        <div class="col-md-6 form-group">
          <label>Email</label>
          <input type="email" class="form-control" name="email" value="<?= esc(old('email') ?? ($cliente['email'] ?? '')) ?>">
        </div>

        <div class="col-md-12 form-group">
          <label>Dirección</label>
          <input class="form-control" name="direccion" value="<?= esc(old('direccion') ?? ($cliente['direccion'] ?? '')) ?>">
        </div>
      </div>

      <button class="btn btn-primary">
        <i class="mdi mdi-content-save"></i> Guardar cambios
      </button>
      <a href="<?= base_url('microempresa/clientes') ?>" class="btn btn-light">Volver</a>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
