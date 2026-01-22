<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Historial: <?= esc($cliente['nombre']) ?></h3>
  <a href="<?= base_url('microempresa/clientes') ?>" class="btn btn-light">Volver</a>
</div>

<?php if (!$ventasDisponibles): ?>
  <div class="alert alert-warning">
    Aún no existe la tabla <b>ventas</b>. Cuando completes el módulo de POS/Ventas, aquí se mostrará automáticamente el historial.
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <?php if (empty($ventas)): ?>
      <div class="text-muted">Sin compras registradas.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>#</th>
              <th>Fecha</th>
              <th>Total</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($ventas as $v): ?>
              <tr>
                <td><?= esc($v['id']) ?></td>
                <td><?= esc($v['fecha'] ?? ($v['created_at'] ?? '-')) ?></td>
                <td><?= number_format((float)($v['total'] ?? 0), 2) ?></td>
                <td><?= esc($v['estado'] ?? 'OK') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
