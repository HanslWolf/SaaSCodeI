<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Movimientos de inventario</h3>
  <a href="<?= base_url('microempresa/inventario') ?>" class="btn btn-secondary">Volver</a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <h4 class="card-title mb-1"><?= esc($producto['nombre']) ?></h4>
    <p class="text-muted mb-0">Stock actual: <b><?= (int)($producto['stock'] ?? 0) ?></b></p>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Tipo</th>
            <th>Cantidad</th>
            <th>Antes</th>
            <th>Después</th>
            <th>Motivo</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($movimientos)): ?>
          <tr><td colspan="6" class="text-center text-muted">Sin movimientos</td></tr>
        <?php else: ?>
          <?php foreach ($movimientos as $m): ?>
            <tr>
              <td><?= esc($m['created_at'] ?? '') ?></td>
              <td><?= esc($m['tipo']) ?></td>
              <td><?= (int)$m['cantidad'] ?></td>
              <td><?= (int)$m['stock_antes'] ?></td>
              <td><?= (int)$m['stock_despues'] ?></td>
              <td><?= esc($m['motivo'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
