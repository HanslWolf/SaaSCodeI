<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Stock inicial</h3>
  <a href="<?= base_url('microempresa/inventario') ?>" class="btn btn-secondary">Volver</a>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <p class="text-muted">
      Coloca el stock inicial de cada producto. Si dejas igual, no cambia.
    </p>

    <form method="post" action="<?= base_url('microempresa/inventario/inicial') ?>">
      <?= csrf_field() ?>

      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Stock actual</th>
              <th>Nuevo stock</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($productos as $p): ?>
              <tr>
                <td><?= esc($p['nombre']) ?></td>
                <td><?= (int)($p['stock'] ?? 0) ?></td>
                <td style="max-width:160px;">
                  <input type="number" class="form-control"
                         name="stock[<?= (int)$p['id'] ?>]"
                         value="<?= (int)($p['stock'] ?? 0) ?>">
                </td>
              </tr>
            <?php endforeach; ?>

            <?php if (empty($productos)): ?>
              <tr><td colspan="3" class="text-center text-muted">No hay productos</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <button class="btn btn-primary" type="submit">
        <i class="mdi mdi-content-save"></i> Guardar stock inicial
      </button>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
