<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Ventas Online</h3>
  <a class="btn btn-outline-primary" target="_blank"
     href="<?= base_url('tienda/'.(int)session()->get('microempresa_id')) ?>">
    <i class="mdi mdi-web"></i> Abrir tienda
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
            <th>Código</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th style="width:160px;">Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($ventas)): ?>
            <tr><td colspan="6" class="text-center text-muted">No hay ventas online</td></tr>
          <?php else: ?>
            <?php foreach($ventas as $v): ?>
              <tr>
                <td><?= (int)$v['id'] ?></td>
                <td><?= esc($v['codigo']) ?></td>
                <td><?= number_format((float)$v['total'], 2) ?></td>
                <td>
                  <?php
                    $estado = $v['estado'] ?? 'pendiente_pago';
                    $badge = 'badge-secondary';
                    if ($estado === 'pendiente_pago') $badge = 'badge-warning';
                    if ($estado === 'pagado') $badge = 'badge-info';
                    if ($estado === 'entregado') $badge = 'badge-success';
                    if ($estado === 'cancelado') $badge = 'badge-danger';
                  ?>
                  <span class="badge <?= $badge ?>"><?= esc($estado) ?></span>
                </td>
                <td><?= esc($v['created_at'] ?? '-') ?></td>
                <td>
                  <a class="btn btn-sm btn-primary"
                     href="<?= base_url('microempresa/ventas-online/'.$v['id']) ?>">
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
