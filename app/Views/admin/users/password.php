<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Cambiar Contraseña</h3>
</div>

<?php if (session()->getFlashdata('msg_error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('msg_error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title mb-0">Usuario: <?= esc($user['name']) ?></h4>
      <a href="<?= base_url('admin/users') ?>" class="btn btn-light">Volver</a>
    </div>

    <form method="post" action="<?= base_url('admin/users/' . $user['id'] . '/password') ?>">
      <?= csrf_field() ?>

      <div class="form-group">
        <label>Nueva contraseña</label>
        <input type="password" name="password" class="form-control" required minlength="6">
      </div>

      <div class="form-group">
        <label>Confirmar contraseña</label>
        <input type="password" name="password_confirm" class="form-control" required minlength="6">
      </div>

      <div class="mt-4">
        <button type="submit" class="btn btn-primary">
          <i class="mdi mdi-lock"></i> Actualizar contraseña
        </button>
      </div>

    </form>

  </div>
</div>

<?= $this->endSection() ?>
