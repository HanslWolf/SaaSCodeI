<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Historial de Ventas (POS)</h3>
  <a href="<?= site_url('vendedor/ventas') ?>" class="btn btn-light">Volver</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<?php if (empty($ventas)): ?>
  <div class="alert alert-info">Aún no hay ventas registradas.</div>
<?php else: ?>
  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Fecha</th>
              <th>Total</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($ventas as $v): ?>
              <tr>
                <td><?= esc($v['id']) ?></td>
                <td><?= esc($v['created_at'] ?? '') ?></td>
                <td><?= number_format((float)($v['total'] ?? 0), 2) ?></td>
                <td>
                  <a class="btn btn-sm btn-primary" href="<?= site_url('vendedor/ventas/'.$v['id']) ?>">Ver</a>
                </td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php endif ?>

<?= $this->endSection() ?>
