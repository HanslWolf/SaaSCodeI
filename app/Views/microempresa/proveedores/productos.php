<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <div>
    <h3 class="page-title mb-0">Productos del proveedor</h3>
    <p class="text-muted mb-0"><?= esc($proveedor['nombre'] ?? '') ?></p>
  </div>

  <a href="<?= base_url('microempresa/proveedores') ?>" class="btn btn-light">
    <i class="mdi mdi-arrow-left"></i> Volver
  </a>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="alert alert-info">
  Debes asignar <strong>al menos 2 productos</strong> a este proveedor para continuar.
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?= base_url('microempresa/proveedores/'.$proveedor['id'].'/productos') ?>">
      <?= csrf_field() ?>

      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th style="width:80px;">Asignar</th>
              <th>Producto</th>
              <th>Categoría</th>
              <th>SKU</th>
              <th>Precio</th>
            </tr>
          </thead>
          <tbody>

          <?php if (empty($productos)): ?>
            <tr>
              <td colspan="5" class="text-center text-muted">No hay productos para asignar</td>
            </tr>
          <?php else: ?>
            <?php foreach ($productos as $p): ?>
              <?php $checked = in_array((int)$p['id'], $asignadosIds, true); ?>
              <tr>
                <td>
                  <input type="checkbox" name="productos[]" value="<?= (int)$p['id'] ?>" <?= $checked ? 'checked' : '' ?>>
                </td>
                <td><?= esc($p['nombre'] ?? '') ?></td>
                <td><?= esc($p['categoria_nombre'] ?? '-') ?></td>
                <td><?= esc($p['sku'] ?? '-') ?></td>
                <td><?= number_format((float)($p['precio'] ?? 0), 2) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>

          </tbody>
        </table>
      </div>

      <button class="btn btn-primary mt-3" type="submit">
        <i class="mdi mdi-content-save"></i> Guardar asignación
      </button>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
