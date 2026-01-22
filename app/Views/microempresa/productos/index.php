<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex align-items-center justify-content-between">
  <h3 class="page-title mb-0">Productos</h3>
  <a href="<?= base_url('microempresa/productos/create') ?>" class="btn btn-primary">
    <i class="mdi mdi-plus"></i> Nuevo producto
  </a>
</div>

<?php if (session()->getFlashdata('warning')): ?>
  <div class="alert alert-warning">
    <?= esc(session()->getFlashdata('warning')) ?>
  </div>
<?php endif; ?>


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
            <th>Nombre</th>
            <th>Categoría</th>
            <th>SKU</th>
            <th>Precio</th>
            <th>Estado</th>
            <th style="width:260px;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($productos)): ?>
            <?php foreach ($productos as $p): ?>
              <?php $activo = (int)($p['is_active'] ?? 0); ?>
              <tr>
                <td><?= esc($p['nombre'] ?? '') ?></td>
                <td><?= esc($p['categoria_nombre'] ?? '-') ?></td>
                <td><?= esc($p['sku'] ?? '-') ?></td>
                <td><?= number_format((float)($p['precio'] ?? 0), 2) ?></td>

                <td>
                  <?php if ($activo === 1): ?>
                    <span class="badge badge-success">Activo</span>
                  <?php else: ?>
                    <span class="badge badge-secondary">Inactivo</span>
                  <?php endif; ?>
                </td>

                <td>
                  <a class="btn btn-sm btn-warning" href="<?= base_url('microempresa/productos/'.$p['id'].'/edit') ?>">
                    Editar
                  </a>

                  <form method="post" action="<?= base_url('microempresa/productos/'.$p['id'].'/toggle') ?>" style="display:inline;">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm <?= ($activo === 1 ? 'btn-danger' : 'btn-success') ?>" type="submit">
                      <?= ($activo === 1 ? 'Desactivar' : 'Activar') ?>
                    </button>
                  </form>

                  <form method="post" action="<?= base_url('microempresa/productos/'.$p['id'].'/delete') ?>" style="display:inline;">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" type="submit"
                            onclick="return confirm('¿Eliminar producto?')">
                      Eliminar
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center text-muted">No hay productos</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
