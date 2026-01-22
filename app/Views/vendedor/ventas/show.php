<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Venta #<?= esc($venta['id']) ?></h3>
  <a href="<?= site_url('vendedor/ventas/historial') ?>" class="btn btn-light">Volver</a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <p><b>Fecha:</b> <?= esc($venta['created_at'] ?? '') ?></p>
    <p><b>Total:</b> <?= number_format((float)($venta['total'] ?? 0), 2) ?></p>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Cant.</th>
            <th>Precio</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><?= esc($it['nombre'] ?? '') ?></td>
              <td><?= esc($it['cantidad']) ?></td>
              <td><?= number_format((float)$it['precio'], 2) ?></td>
              <td><?= number_format((float)$it['subtotal'], 2) ?></td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
