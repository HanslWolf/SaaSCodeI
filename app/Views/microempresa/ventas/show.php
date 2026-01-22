<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Venta #<?= (int)$venta['id'] ?></h3>
  <a href="<?= base_url('microempresa/ventas') ?>" class="btn btn-light">Volver</a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <p><b>Total:</b> <?= number_format((float)$venta['total'], 2) ?></p>
    <p><b>Fecha:</b> <?= esc($venta['created_at'] ?? '') ?></p>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Cant.</th>
            <th>Precio</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($detalles as $d): ?>
            <tr>
              <td><?= esc($d['producto_nombre'] ?? '-') ?></td>
              <td><?= (int)$d['cantidad'] ?></td>
              <td><?= number_format((float)$d['precio'], 2) ?></td>
              <td><?= number_format((float)$d['subtotal'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($detalles)): ?>
            <tr><td colspan="4" class="text-center text-muted">Sin detalle</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
