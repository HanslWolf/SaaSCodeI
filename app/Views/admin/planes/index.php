<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Planes</h3>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">Listado</h4>
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Límite usuarios</th>
            <th>Límite productos</th>
            <th>Activo</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($planes as $p): ?>
          <tr>
            <td><?= esc($p['nombre']) ?></td>
            <td><?= esc($p['precio_mensual']) ?></td>
            <td><?= esc($p['limite_usuarios']) ?></td>
            <td><?= esc($p['limite_productos']) ?></td>
            <td><span class="badge <?= ((int)$p['is_active']===1?'badge-success':'badge-danger') ?>">
              <?= ((int)$p['is_active']===1?'SI':'NO') ?>
            </span></td>
            <td>
              <form method="post" action="<?= base_url('admin/planes/'.$p['id'].'/toggle') ?>">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-danger" type="submit">
                  <?= ((int)$p['is_active']===1?'Desactivar':'Activar') ?>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
