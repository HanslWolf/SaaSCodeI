<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Detalle de compra</h3>
  <a href="<?= base_url('microempresa/compras') ?>" class="btn btn-light">
    <i class="mdi mdi-arrow-left"></i> Volver
  </a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <div class="row">
      <div class="col-md-4"><b>Fecha:</b> <?= esc($compra['fecha']) ?></div>
      <div class="col-md-4"><b>Proveedor:</b> <?= esc($proveedor['nombre'] ?? '-') ?></div>
      <div class="col-md-4"><b>Total:</b> <?= number_format((float)$compra['total'], 2) ?></div>
    </div>
    <?php if (!empty($compra['notas'])): ?>
      <div class="mt-2 text-muted"><b>Notas:</b> <?= esc($compra['notas']) ?></div>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">Productos comprados</h4>

    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($detalles as $d): ?>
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
