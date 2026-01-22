<?= $this->extend('layouts/celestial') ?>
<?= $this->section('content') ?>

<div class="page-header">
  <h3 class="page-title">Crear Usuario</h3>
</div>

<?php if (session()->getFlashdata('msg_error')): ?>
  <div class="alert alert-danger"><?= esc(session()->getFlashdata('msg_error')) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="card-title mb-0">Nuevo usuario</h4>
      <a href="<?= base_url('admin/users') ?>" class="btn btn-light">Volver</a>
    </div>

    <form method="post" action="<?= base_url('admin/users') ?>">
      <?= csrf_field() ?>

      <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="name" class="form-control" value="<?= esc(old('name') ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= esc(old('email') ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label>Rol</label>
        <select name="role_id" class="form-control" required>
          <?php foreach ($roles as $r): ?>
            <option value="<?= esc($r['id']) ?>" <?= (old('role_id') == $r['id']) ? 'selected' : '' ?>>
              <?= esc($r['nombre']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Microempresa</label>
        <select name="microempresa_id" class="form-control">
          <option value="">-- Ninguna --</option>
          <?php foreach ($empresas as $e): ?>
            <option value="<?= esc($e['id']) ?>" <?= (old('microempresa_id') == $e['id']) ? 'selected' : '' ?>>
              <?= esc($e['nombre']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <small class="text-muted">Solo aplica para propietario y vendedor.</small>
      </div>

      <div class="form-group">
        <label>Contraseña</label>
        <input type="password" name="password" class="form-control" required minlength="6">
      </div>

      <div class="form-group">
        <label>Confirmar contraseña</label>
        <input type="password" name="password_confirm" class="form-control" required minlength="6">
      </div>

      <div class="mt-4">
        <button type="submit" class="btn btn-primary">
          <i class="mdi mdi-plus"></i> Crear
        </button>
      </div>
    </form>

  </div>
</div>

<?= $this->endSection() ?>
