<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Ventas (POS)</h3>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <p class="text-muted">Selecciona productos y cantidades. (En el siguiente paso lo conectamos a BD y descontamos stock).</p>

    <form method="post" action="<?= base_url('vendedor/ventas') ?>">
      <?= csrf_field() ?>

      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Producto</th>
              <th style="width:180px;">Cantidad</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($productos)): ?>
              <tr><td colspan="2" class="text-center text-muted">No hay productos</td></tr>
            <?php else: ?>
              <?php foreach ($productos as $p): ?>
                <tr>
                  <td><?= esc($p['nombre']) ?></td>
                  <td>
                    <input type="number" class="form-control" name="cantidades[<?= (int)$p['id'] ?>]" min="0" value="0">
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <button class="btn btn-primary" type="submit">
        <i class="mdi mdi-cart"></i> Registrar venta
      </button>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
