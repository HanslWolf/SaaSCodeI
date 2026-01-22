<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Inventario (Stock)</h3>

  <div>
    <a href="<?= base_url('microempresa/inventario/inicial') ?>" class="btn btn-outline-primary">
      <i class="mdi mdi-database-plus"></i> Stock inicial
    </a>

    <?php if ((int)$soloBajo === 1): ?>
      <a href="<?= base_url('microempresa/inventario') ?>" class="btn btn-secondary ml-2">
        Ver todo
      </a>
    <?php else: ?>
      <a href="<?= base_url('microempresa/inventario?bajo=1') ?>" class="btn btn-warning ml-2">
        <i class="mdi mdi-alert"></i> Bajo stock
      </a>
    <?php endif; ?>
  </div>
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
            <th>Producto</th>
            <th>Categoría</th>
            <th>Stock</th>
            
            <th>Stock mínimo</th>
            <th>Estado</th>
            <th style="width:320px;">Acciones</th>
          </tr>
        </thead>
        <tbody>

        <?php if (empty($productos)): ?>
          <tr><td colspan="7" class="text-center text-muted">No hay productos</td></tr>
        <?php else: ?>
          <?php foreach ($productos as $p): ?>
            <?php
              $stock = (int)($p['stock'] ?? 0);
              $min   = (int)($p['stock_minimo'] ?? 0);
              $bajo  = ($stock <= $min && $min > 0);
              $activo = (int)($p['is_active'] ?? 1);
            ?>
            <tr>
              <td><?= esc($p['nombre']) ?></td>
              <td><?= esc($p['categoria_nombre'] ?? '-') ?></td>
              <td>
                <?php if ($bajo): ?>
                  <span class="badge badge-danger"><?= $stock ?></span>
                <?php else: ?>
                  <span class="badge badge-success"><?= $stock ?></span>
                <?php endif; ?>
              </td>
              <td><?= esc($p['unidad'] ?? '-') ?></td>
              <td><?= $min ?></td>
              <td>
                <?= $activo === 1 ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-secondary">Inactivo</span>' ?>
              </td>
              <td>
                <a class="btn btn-sm btn-outline-primary"
                   href="<?= base_url('microempresa/inventario/'.$p['id'].'/ajuste') ?>">
                  Ajustar
                </a>

                <a class="btn btn-sm btn-outline-dark"
                   href="<?= base_url('microempresa/inventario/'.$p['id'].'/movimientos') ?>">
                  Movimientos
                </a>

                <a class="btn btn-sm btn-warning"
                   href="<?= base_url('microempresa/productos/'.$p['id'].'/edit') ?>">
                  Editar producto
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
