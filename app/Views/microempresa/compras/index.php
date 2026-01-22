<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Compras a proveedores</h3>
  <a href="<?= base_url('microempresa/compras/create') ?>" class="btn btn-primary">
    <i class="mdi mdi-plus"></i> Nueva compra
  </a>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Proveedor</th>
            <th>Total</th>
            <th>Estado</th>
            <th style="width:120px;">Ver</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($compras)): ?>
            <tr><td colspan="5" class="text-center text-muted">No hay compras registradas</td></tr>
          <?php else: ?>
            <?php foreach ($compras as $c): ?>
              <tr>
                <td><?= esc($c['fecha']) ?></td>
                <td><?= esc($c['proveedor_nombre'] ?? '-') ?></td>
                <td><?= number_format((float)$c['total'], 2) ?></td>
                <td><span class="badge badge-info"><?= esc($c['estado']) ?></span></td>
                <td>
                  <a class="btn btn-sm btn-outline-primary" href="<?= base_url('microempresa/compras/'.$c['id']) ?>">
                    Detalle
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
