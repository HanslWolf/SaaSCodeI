<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Editar Proveedor</h3>
  <a href="<?= base_url('microempresa/proveedores') ?>" class="btn btn-light">
    <i class="mdi mdi-arrow-left"></i> Volver
  </a>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card mb-4">
  <div class="card-body">
    <h4 class="card-title">Datos del proveedor</h4>

    <form method="post" action="<?= base_url('microempresa/proveedores/'.$proveedor['id'].'/update') ?>">
      <?= csrf_field() ?>

      <div class="row">
        <div class="col-md-6 form-group">
          <label>Nombre *</label>
          <input type="text" class="form-control" name="nombre" required value="<?= esc(old('nombre') ?? $proveedor['nombre']) ?>">
        </div>

        <div class="col-md-6 form-group">
          <label>NIT</label>
          <input type="text" class="form-control" name="nit" value="<?= esc(old('nit') ?? ($proveedor['nit'] ?? '')) ?>">
        </div>

        <div class="col-md-6 form-group">
          <label>Teléfono</label>
          <input type="text" class="form-control" name="telefono" value="<?= esc(old('telefono') ?? ($proveedor['telefono'] ?? '')) ?>">
        </div>

        <div class="col-md-6 form-group">
          <label>Email</label>
          <input type="email" class="form-control" name="email" value="<?= esc(old('email') ?? ($proveedor['email'] ?? '')) ?>">
        </div>

        <div class="col-md-12 form-group">
          <label>Dirección</label>
          <input type="text" class="form-control" name="direccion" value="<?= esc(old('direccion') ?? ($proveedor['direccion'] ?? '')) ?>">
        </div>
      </div>

      <hr>

      <h4 class="card-title">Datos de pago</h4>

      <div class="row">
        <div class="col-md-3 form-group">
          <label>Método de pago</label>
          <select class="form-control" name="metodo_pago">
            <?php
              $metodos = ['' => '-- Seleccione --', 'efectivo'=>'Efectivo', 'transferencia'=>'Transferencia', 'qr'=>'QR'];
              $actual = old('metodo_pago') ?? ($proveedor['metodo_pago'] ?? '');
              foreach($metodos as $k=>$v):
            ?>
              <option value="<?= $k ?>" <?= ($actual === $k ? 'selected' : '') ?>><?= $v ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3 form-group">
          <label>Banco</label>
          <input type="text" class="form-control" name="banco" value="<?= esc(old('banco') ?? ($proveedor['banco'] ?? '')) ?>">
        </div>

        <div class="col-md-3 form-group">
          <label>Nro. cuenta</label>
          <input type="text" class="form-control" name="nro_cuenta" value="<?= esc(old('nro_cuenta') ?? ($proveedor['nro_cuenta'] ?? '')) ?>">
        </div>

        <div class="col-md-3 form-group">
          <label>Titular</label>
          <input type="text" class="form-control" name="titular_cuenta" value="<?= esc(old('titular_cuenta') ?? ($proveedor['titular_cuenta'] ?? '')) ?>">
        </div>
      </div>

      <div class="mt-4">
        <button class="btn btn-primary" type="submit">
          <i class="mdi mdi-content-save"></i> Guardar proveedor
        </button>
      </div>

    </form>
  </div>
</div>

<?= $this->endSection() ?>
