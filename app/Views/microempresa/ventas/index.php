<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Ventas (POS)</h3>
  <a href="<?= base_url('microempresa/ventas/create') ?>" class="btn btn-primary">
    <i class="mdi mdi-plus"></i> Nueva venta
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
            <th>#</th>
            <th>Total</th>
            <th>Fecha</th>
            <th style="width:160px;">Acción</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($ventas)): ?>
          <tr><td colspan="4" class="text-center text-muted">No hay ventas</td></tr>
        <?php else: ?>
          <?php foreach ($ventas as $v): ?>
            <tr>
              <td><?= (int)$v['id'] ?></td>
              <td><?= number_format((float)$v['total'], 2) ?></td>
              <td><?= esc($v['created_at'] ?? '') ?></td>
              <td>
                <a class="btn btn-sm btn-outline-primary"
                   href="<?= base_url('microempresa/ventas/'.$v['id']) ?>">
                  Ver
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
