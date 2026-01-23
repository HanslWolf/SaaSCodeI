<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Checkout</h3>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= base_url("tienda/$microId/checkout") ?>">
      <?= csrf_field() ?>

      <div class="form-group">
        <label>Nombre *</label>
        <input class="form-control" name="nombre" required value="<?= esc(old('nombre')) ?>">
      </div>

      <div class="form-group">
        <label>NIT/CI</label>
        <input class="form-control" name="nit_ci" value="<?= esc(old('nit_ci')) ?>">
      </div>

      <div class="form-group">
        <label>Teléfono</label>
        <input class="form-control" name="telefono" value="<?= esc(old('telefono')) ?>">
      </div>

      <div class="form-group">
        <label>Email</label>
        <input class="form-control" name="email" type="email" value="<?= esc(old('email')) ?>">
      </div>

      <button type="submit" class="btn btn-primary">Crear pedido y generar QR</button>

      <a href="<?= base_url("tienda/$microId/carrito") ?>" class="btn btn-light">Volver</a>
    </form>
  </div>
</div>

<?= $this->endSection() ?>