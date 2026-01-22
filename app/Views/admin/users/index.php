<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Gestión de Usuarios</h3>
</div>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="alert alert-success"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title mb-0">Usuarios</h4>
      <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary">
        <i class="mdi mdi-plus"></i> Crear usuario
      </a>
    </div>

    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Rol</th>
          <th>Microempresa</th>
          <th>Activo</th>
          <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($users as $u): ?>
          <tr>
            <td><?= esc($u['id']) ?></td>
            <td><?= esc($u['name']) ?></td>
            <td><?= esc($u['email']) ?></td>
            <td><?= esc($u['role']) ?></td>
            <td><?= esc($u['microempresa'] ?? '-') ?></td>
            <td>
              <span class="badge <?= ((int)$u['is_active']===1 ? 'badge-success' : 'badge-danger') ?>">
                <?= ((int)$u['is_active']===1 ? 'SI' : 'NO') ?>
              </span>
            </td>
            <td>
              <a class="btn btn-sm btn-warning" href="<?= base_url("admin/users/{$u['id']}/edit") ?>">Editar</a>
              <a class="btn btn-sm btn-info" href="<?= base_url("admin/users/{$u['id']}/password") ?>">Pass</a>

              <form action="<?= base_url("admin/users/{$u['id']}/toggle") ?>" method="post" style="display:inline;">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-danger" type="submit">
                  <?= ((int)$u['is_active']===1 ? 'Desactivar' : 'Activar') ?>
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
